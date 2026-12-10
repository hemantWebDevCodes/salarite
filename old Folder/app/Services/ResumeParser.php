<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use InvalidArgumentException;

/**
 * Resume -> form fields. 100% free: no API, no paid service.
 * Reads text from PDF / DOCX and finds details with rules (regex).
 * Results are best effort: the form highlights autofilled fields so the user can review them.
 */
class ResumeParser
{
    private const MONTHS = 'Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec';
    private const MON = '(?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\.?,?[\s\-\']*';
    // order matters: full dates (2022-06-01, 01/06/2022) first. "2011-12" style school sessions are not months.
    private const DT = '(?:(?!20(?:09-10|10-11|11-12))(?:19|20)\d{2}-(?:0[1-9]|1[0-2])(?:-\d{2})?(?!\d)|\d{1,2}[\/\-.]\d{1,2}[\/\-.](?:19|20)\d{2}|(?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\.?\s*\'\d{2}|(?:' . self::MON . '|\d{1,2}[\/\-.])?(?:19|20)\d{2})';
    // words that mean "still working here"
    private const NOW = 'present|currently(?:\s+working)?|current|till\s+(?:date|now|today)|to\s+date|ongoing|now|today|continuing';
    private const RANGE = '/(' . self::DT . ')\s*(?:-|\x{2013}|\x{2014}|to|till|until)\s*(' . self::DT . '|' . self::NOW . '|date)/iu';
    private const BUL = '/^[\x{2022}\x{25CF}\x{25AA}\-\*]/u';
    private const PRESENT = '/\b(?:' . self::NOW . ')\b/i';

    private const ROLE_LIST = 'developer|dev|engineer|designer|manager|analyst|executive|intern|internship|trainee|consultant|lead|architect|administrator|admin|officer|specialist|associate|tester|programmer|accountant|recruiter|writer|editor|coordinator|supervisor|teacher|trainer|director|head|founder|owner|assistant|representative|advisor|adviser|scientist|strategist|marketer|technician|operator|agent|sde|swe|qa|devops|freelancer|auditor|planner|producer|animator|artist|photographer|tutor|lecturer|professor|instructor|clerk|cashier|telecaller|counsellor|counselor';
    private const ROLE_WORDS = '/\b(' . self::ROLE_LIST . ')\b/i';

    // words that usually appear in a company name
    private const COMPANY_HINT = '/\b(?:pvt|private|ltd|limited|llp|inc|corp|corporation|company|technologies|solutions|services|systems|infotech|softech|enterprises|industries|labs|studios?|agency|consultancy|networks|innovations|ventures)\b/i';

    private const SKIP_PART = '/^(?:since|from|w\.?e\.?f\.?|remote|hybrid|on-?site|full[\s\-]?time|part[\s\-]?time|contract|permanent|freelance|responsibilities|key\s+responsibilities|roles?\s*(?:&|and)\s*responsibilities|description|projects?|tech\s+stack|technologies|company(?:\s+name)?|organi[sz]ation|employer|designation|position|job\s+(?:title|role|profile)|role|location)$/i';

    // "Company: Zeta Labs", "Designation - Analyst": the label is not part of the value
    private const LABEL = '/^(?:company(?:\s+name)?|organi[sz]ation(?:\s+name)?|employer(?:\s+name)?|designation|position|job\s+(?:title|role|profile)|role|title|location|place)\s*[:\-\x{2013}]\s*/iu';

    private const HEADINGS = '/^(?:summary|profile|objective|career\s+objective|professional\s+summary|experience|work\s+experience|professional\s+experience|employment(?:\s+history)?|work\s+history|education(?:al)?(?:\s+(?:qualifications?|details|background|profile|summary|history))?(?:\s*(?:&|and)\s*[a-z ]{3,25})?|academic(?:s|\s+(?:qualifications?|details|background|profile|record))?|qualifications?|skills?|technical\s+skills|key\s+skills|professional\s+skills|it\s+skills|core\s+competenc(?:y|ies)|areas?\s+of\s+expertise|tools?(?:\s*(?:&|and)\s*technologies)?|projects?|academic\s+projects?|personal\s+projects?|certifications?|certificates?|courses?|trainings?|achievements?|key\s+achievements?|awards?|extra[\s\-]?curricular(?:\s+activities)?|co[\s\-]?curricular(?:\s+activities)?|languages?(?:\s+known)?|interests?|hobbies|declaration|personal\s+(?:details|information|profile|data)|references?|strengths)\s*:?$/i';

    // section starts
    private const EXP_HEAD = '/^(?:(?:work|professional|employment|career|relevant|industry|industrial|organi[sz]ational|internship|job)\s+(?:experience|history|background|summary)|experience|internships?|employment(?:\s+(?:history|details))?|work\s+history)(?:\s*(?:&|and|\/)\s*(?:internships?|experience|trainings?))?\s*(?:[:\-]|\([^)]*\))?\s*$/i';
    // sections whose dated lines must never be read as a job
    private const NOT_JOB_HEAD = '/^(?:(?:(?:academic|personal|key|major|college|live)\s+)?projects?(?:\s+(?:details|undertaken|work))?|(?:certifications?|certificates?|courses?|trainings?|achievements?|awards?|extra[\s\-]?curricular(?:\s+activities)?|co[\s\-]?curricular(?:\s+activities)?|positions?\s+of\s+responsibility)(?:\s*(?:&|and)\s*[a-z ]{3,25})?)\s*[:\-]?$/i';
    private const EDU_HEAD = '/^(?:education(?:al)?(?:\s+(?:qualifications?|details|background|profile|summary|history))?(?:\s*(?:&|and)\s*[a-z ]{3,25})?|academic(?:s|\s+(?:qualifications?|details|background|profile|record))?|qualifications?)\s*:?$/i';

    // education levels (case-insensitive, with a few uppercase-only short names)
    private const PG_RE = '/\b(M\.?\s?Tech|MTech|M\.?\s?Sc|MSc|MBA|MCA|PGDM|M\.?\s?Com|MCom|Masters?\s+(?:of|in)\s+[A-Za-z]+(?:\s+[A-Za-z]+)?|(?-i:M\.E\.?|M\.A\.?|MA))(?![A-Za-z])/i';
    private const UG_RE = '/\b(B\.?\s?Tech|BTech|B\.?\s?Sc|BSc|B\.?\s?Com|BCom|BBA|BCA|B\.?\s?Des|Diploma|Bachelors?\s+(?:of|in)\s+[A-Za-z]+(?:\s+[A-Za-z]+)?|(?-i:B\.E\.?|B\.A\.?|BA|BE))(?![A-Za-z])/i';
    private const HS12_RE = '/\b(?:12th|XII|senior\s+secondary|higher\s+secondary|HSC|intermediate|class\s*(?:12|XII))\b/i';
    private const HS10_RE = '/\b(?:10th|secondary|SSC|matriculation|high\s+school|class\s*(?:10|X))\b/i';

    private const COURSE_NAMES = [
        'btech' => 'B.Tech', 'mtech' => 'M.Tech', 'bsc' => 'B.Sc', 'msc' => 'M.Sc', 'bcom' => 'B.Com', 'mcom' => 'M.Com',
        'bba' => 'BBA', 'bca' => 'BCA', 'mba' => 'MBA', 'mca' => 'MCA', 'pgdm' => 'PGDM', 'bdes' => 'B.Des',
        'diploma' => 'Diploma', 'be' => 'B.E.', 'ba' => 'B.A.', 'ma' => 'M.A.', 'me' => 'M.E.',
    ];

    private const SKILLS = [
        'PHP', 'Laravel', 'CodeIgniter', 'JavaScript', 'TypeScript', 'jQuery', 'AJAX', 'React', 'Angular', 'Vue',
        'Node.js', 'Express', 'HTML', 'CSS', 'Bootstrap', 'Tailwind', 'MySQL', 'PostgreSQL', 'MongoDB',
        'REST API', 'Git', 'GitHub', 'WordPress', 'Python', 'Django', 'Java', 'Spring Boot', 'C++', 'C#', '.NET',
        'Figma', 'Adobe XD', 'Photoshop', 'Illustrator', 'UI/UX', 'SEO', 'Excel', 'Docker', 'AWS', 'Flutter',
    ];

    private const LANGUAGES = [
        'Hindi', 'English', 'Rajasthani', 'Gujarati', 'Marathi', 'Punjabi', 'Bengali', 'Tamil', 'Telugu', 'Kannada',
        'Malayalam', 'Urdu', 'Odia',
    ];

    private const STATES = [
        'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Goa', 'Gujarat', 'Haryana',
        'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur',
        'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana',
        'Tripura', 'Uttar Pradesh', 'Uttarakhand', 'West Bengal', 'Delhi', 'Chandigarh', 'Jammu and Kashmir',
    ];

    // longer names first
    private const CITIES = [
        'New Delhi', 'Jaipur', 'Delhi', 'Shahdara', 'Noida', 'Gurugram', 'Gurgaon', 'Mumbai', 'Pune', 'Bengaluru',
        'Bangalore', 'Hyderabad', 'Chennai', 'Kolkata', 'Ahmedabad', 'Jodhpur', 'Udaipur', 'Kota', 'Ajmer', 'Bikaner',
        'Lucknow', 'Indore', 'Bhopal', 'Chandigarh', 'Surat', 'Nagpur', 'Sikar', 'Alwar',
    ];

    /* ------------------------------------------------------------------ */
    /* Text extraction                                                     */
    /* ------------------------------------------------------------------ */

    public function extractText(UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $path = $file->getRealPath();

        if ($ext === 'pdf') {
            $text = (new \Smalot\PdfParser\Parser())->parseFile($path)->getText();
        } elseif ($ext === 'docx') {
            $text = $this->docxText($path);
        } else {
            throw new InvalidArgumentException('Please upload a PDF or DOCX resume.');
        }

        $text = preg_replace("/[ \t]+/u", ' ', $text);
        $text = preg_replace("/(\R\s*){3,}/u", "\n\n", $text);

        return trim($text);
    }

    private function docxText(string $path): string
    {
        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            throw new InvalidArgumentException('Could not open this DOCX file.');
        }
        $stat = $zip->statName('word/document.xml');
        if (!$stat || $stat['size'] > 10 * 1024 * 1024) {
            $zip->close();
            throw new InvalidArgumentException('This DOCX file could not be read.');
        }
        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        $xml = preg_replace('/<\/w:p>/', "\n", $xml);
        $xml = preg_replace('/<w:tab\s*\/>/', ' ', $xml);

        return html_entity_decode(strip_tags($xml), ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    public function parse(string $text): array
    {
        return ['mode' => 'rules', 'data' => $this->parseWithRules($text)];
    }

    /* ------------------------------------------------------------------ */
    /* Rules parser                                                        */
    /* ------------------------------------------------------------------ */

    private function parseWithRules(string $text): array
    {
        $d = [];
        $lines = array_values(array_filter(array_map('trim', preg_split('/\R/u', $text)), fn ($l) => $l !== ''));

        /* ---- contact ---- */
        if (preg_match('/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i', $text, $m)) {
            $d['email'] = strtolower($m[0]);
        }
        if (preg_match('/(?<!\d)(?:\+?91[\s\-]?)?([6-9]\d{4}[\s\-]?\d{5})(?!\d)/', $text, $m)) {
            $d['phone'] = preg_replace('/\D/', '', $m[1]);
        }
        if (preg_match('~(?:https?://)?(?:www\.)?linkedin\.com/in/[A-Za-z0-9\-_%]+~i', $text, $m)) {
            $d['linkedin'] = preg_match('~^https?://~i', $m[0]) ? $m[0] : 'https://' . $m[0];
        }
        foreach (array_slice($lines, 0, 6) as $line) {
            $words = preg_split('/\s+/u', $line);
            if (
                count($words) >= 2 && count($words) <= 4
                && preg_match('/^[\p{L}][\p{L}.\' ]{2,40}$/u', $line)
                && !preg_match('/resume|curriculum|vitae|profile|objective|summary|contact/i', $line)
            ) {
                $d['full_name'] = mb_convert_case(mb_strtolower($line), MB_CASE_TITLE);
                break;
            }
        }

        /* ---- personal details ---- */
        if (preg_match('/(?:date\s+of\s+birth|\bd\.?\s?o\.?\s?b\b\.?|birth\s*date)\s*[:\-]?\s*([^\n]{6,32})/i', $text, $m)) {
            if ($dob = $this->parseDob($m[1])) {
                $d['dob'] = $dob;
            }
        }
        if (preg_match('/\b(?:gender|sex)\b\s*[:\-]?\s*(male|female|transgender|other)\b/i', $text, $m)) {
            $g = strtolower($m[1]);
            $d['gender'] = in_array($g, ['male', 'female'], true) ? ucfirst($g) : 'Other';
        }
        if (preg_match('/\bmarital\s+status\b\s*[:\-]?\s*(single|unmarried|married|divorced|widow(?:ed)?)\b/i', $text, $m)) {
            $ms = strtolower($m[1]);
            if ($ms === 'unmarried' || $ms === 'single') {
                $d['marital_status'] = 'Single';
            } elseif ($ms === 'married') {
                $d['marital_status'] = 'Married';
            } elseif ($ms === 'divorced') {
                $d['marital_status'] = 'Divorced';
            } else {
                $d['marital_status'] = 'Widowed';
            }
        }

        foreach ($lines as $i => $line) {
            if (preg_match('/^(?:permanent\s+|current\s+|residential\s+|correspondence\s+|home\s+)?address\b\s*[:\-]?\s*(.*)$/i', $line, $m)) {
                $addr = $m[1];
                for ($k = 1; $k <= 2 && isset($lines[$i + $k]); $k++) {
                    $nx = $lines[$i + $k];
                    if (preg_match(self::HEADINGS, $nx) || preg_match('/^[A-Za-z ]{2,25}\s*:/', $nx) || mb_strlen($addr . $nx) > 220) {
                        break;
                    }
                    $addr .= ', ' . $nx;
                }
                $d = array_merge($d, $this->parseAddress($addr));
                break;
            }
        }
        if (!isset($d['city'])) {
            foreach (array_slice($lines, 0, 12) as $l) {
                if (($c = $this->matchCity($l)) !== null) {
                    $d['city'] = $c;
                    break;
                }
            }
        }

        /* ---- skills, languages, certificates ---- */
        $skills = [];
        foreach (self::SKILLS as $skill) {
            if (preg_match('/(?<![\w+#.])' . preg_quote($skill, '/') . '(?![\w+#])/i', $text)) {
                $skills[] = $skill;
            }
        }
        if ($skills) {
            $d['key_skills'] = implode(',', array_slice($skills, 0, 15));
        }

        if (preg_match('/languages?(?:\s+known)?\s*[:\-]?\s*(.{0,160})/is', $text, $m)) {
            $langs = [];
            foreach (self::LANGUAGES as $l) {
                if (stripos($m[1], $l) !== false) {
                    $langs[] = $l;
                }
            }
            if ($langs) {
                $d['languages'] = implode(',', $langs);
            }
        }

        $certLines = $this->section($lines, '/^(?:certifications?|certificates?|courses?(?:\s*(?:&|and)\s*certifications?)?|trainings?(?:\s*(?:&|and)\s*certifications?)?)\s*:?$/i', 15);
        $certs = [];
        foreach ($certLines as $cl) {
            $cl = trim(preg_replace(self::BUL, '', $cl));
            $cl = trim(str_replace(',', ' ', $cl));
            if (mb_strlen($cl) >= 3 && mb_strlen($cl) <= 100) {
                $certs[] = $cl;
            }
        }
        if ($certs) {
            $d['certifications'] = implode(',', array_slice($certs, 0, 8));
        }

        /* ---- experience ---- */
        $expLines = $this->expSection($lines, 90);
        $jobs = $expLines ? $this->parseJobs($expLines) : [];
        if (!$jobs) {
            // heading missing or not recognised: look at the whole resume, but only accept lines with a real job title
            $jobs = $this->parseJobs($this->withoutOtherSections($lines), true);
        }
        if (!$jobs && $expLines) {
            $jobs = $this->parseJobsLoose($expLines);
        }

        // total experience: what the resume says first, otherwise added up from the job dates
        $months = $this->statedExperience($text) ?? $this->datedExperience($jobs);
        if ($months !== null && $months <= 40 * 12) {
            $d['experience_years'] = intdiv($months, 12);
            $d['experience_months'] = $months % 12;
        }

        if ($jobs) {
            // only internships so far: select the "Intern" option instead of "Experienced"
            $notIntern = array_filter($jobs, fn ($j) => !preg_match('/\b(?:intern|internship)\b/i', $j['role']));
            $d['work_status'] = $notIntern ? 'experienced' : 'intern';

            // current job = the one whose end date is "Present" / "Till date" / "Current"
            $currentIdx = null;
            foreach ($jobs as $idx => $j) {
                if ($j['end'] && isset($j['end']['present'])) {
                    $currentIdx = $idx;
                    break;
                }
            }
            // no current job: use the latest one as "last company"
            $mainIdx = $currentIdx ?? $this->latestJob($jobs);
            $d['company'] = $jobs[$mainIdx]['company'];
            $d['job_role'] = $jobs[$mainIdx]['role'];
            $d['currently_employed'] = $currentIdx !== null ? '1' : '0';

            // work history list (current job first, with start date and "I currently work here")
            $cur = [];
            $prev = [];
            foreach ($jobs as $idx => $j) {
                if (empty($j['company'])) {
                    continue;
                }
                $isCur = $idx === $currentIdx;
                $row = array_filter([
                    'company'    => $j['company'],
                    'role'       => $j['role'],
                    'location'   => $j['location'],
                    'start_date' => $this->toIso($j['start'], false),
                    'end_date'   => $isCur ? null : $this->toIso($j['end'], true),
                    'is_current' => $isCur ? '1' : null,
                ]);
                if ($isCur) {
                    $cur[] = $row;
                } else {
                    $prev[] = $row;
                }
            }
            $list = array_merge($cur, $prev);
            if ($list) {
                $d['employment'] = array_slice($list, 0, 8);
            }
        } elseif ($months) {
            $d['work_status'] = 'experienced';
        } elseif (preg_match('/\bfresher\b/i', $text)) {
            $d['work_status'] = 'fresher';
        }

        /* ---- education ---- */
        $eduLines = $this->section($lines, self::EDU_HEAD, 45) ?: $lines;

        // school (12th preferred, else 10th)
        $schoolIdx = null;
        $schoolRe = self::HS12_RE;
        foreach ([self::HS12_RE, self::HS10_RE] as $re) {
            foreach ($eduLines as $i => $line) {
                if (preg_match($re, $line)) {
                    $schoolIdx = $i;
                    $schoolRe = $re;
                    break 2;
                }
            }
        }
        if ($schoolIdx !== null) {
            $block = $this->eduBlock($eduLines, $schoolIdx, $schoolRe);
            if (preg_match('/\bRBSE\b|Rajasthan\s+Board/i', $block)) {
                $d['hs_board'] = 'Rajasthan Board of Secondary Education (RBSE)';
            } elseif (preg_match('/\bCBSE\b|Central\s+Board/i', $block)) {
                $d['hs_board'] = 'CBSE';
            } elseif (preg_match('/\bICSE\b|\bISC\b|Indian\s+Certificate/i', $block)) {
                $d['hs_board'] = 'ICSE';
            } elseif (preg_match('/\bboard\b/i', $block)) {
                $d['hs_board'] = 'Other State Board';
            }
            if (preg_match('/\b(english|hindi)\s+medium\b|\bmedium\s*[:\-]?\s*(english|hindi)\b/i', $block, $m)) {
                $med = ($m[1] ?? '') !== '' ? $m[1] : ($m[2] ?? '');
                $d['hs_medium'] = ucfirst(strtolower($med));
            }
            if ($tok = $this->lastDateTok($block)) {
                $d['hs_passing_year'] = $this->toMonth($tok);
            }
        }

        // graduation / post graduation
        foreach (['pg' => self::PG_RE, 'ug' => self::UG_RE] as $key => $re) {
            foreach ($eduLines as $i => $line) {
                if (!preg_match($re, $line, $m, PREG_OFFSET_CAPTURE)) {
                    continue;
                }
                $raw = $m[1][0];
                $edu = ['course' => $this->courseName($raw)];

                $rest = substr($line, $m[1][1] + strlen($raw));
                $spec = $this->specializationFrom($rest);
                if ($spec === null && isset($eduLines[$i + 1])) {
                    // specialization on its own line below the course
                    $nx = $eduLines[$i + 1];
                    if (mb_strlen($nx) <= 45 && !preg_match('/\d|University|College|Institute|School|Academy|board|' . '%|cgpa|gpa/i', $nx) && !$this->isEduLevelLine($nx)) {
                        $spec = $this->specializationFrom('- ' . $nx);
                    }
                }
                if ($spec !== null) {
                    $edu['specialization'] = $spec;
                }
                if ($inst = $this->institution($eduLines, $i)) {
                    $edu['university'] = $inst;
                }

                $block = $this->eduBlock($eduLines, $i, $re);
                if ($r = $this->range($block)) {
                    $edu['start_year'] = $this->toMonth($r[0]);
                    $edu['pass_year'] = $this->toMonth($r[1]);
                } elseif ($tok = $this->lastDateTok($block)) {
                    $edu['pass_year'] = $this->toMonth($tok);
                }

                $d[$key] = array_filter($edu);
                break;
            }
        }

        return $this->clean($d);
    }

    /* ------------------------------------------------------------------ */
    /* Helpers                                                             */
    /* ------------------------------------------------------------------ */

    private function clean(array $a): array
    {
        foreach ($a as $k => $v) {
            if (is_array($v)) {
                $a[$k] = $this->clean($v);
            }
            if ($a[$k] === null || $a[$k] === '' || $a[$k] === []) {
                unset($a[$k]);
            }
        }

        return $a;
    }

    /** Lines under a heading, until the next heading. */
    private function section(array $lines, string $startRe, int $max = 25): array
    {
        $out = [];
        $found = false;
        foreach ($lines as $line) {
            if (!$found) {
                if (preg_match($startRe, $line)) {
                    $found = true;
                }
                continue;
            }
            if (preg_match(self::HEADINGS, $line)) {
                break;
            }
            $out[] = $line;
            if (count($out) >= $max) {
                break;
            }
        }

        return $out;
    }

    /** All experience / internship sections together (a resume can have both). */
    private function expSection(array $lines, int $max): array
    {
        $out = [];
        $inside = false;
        foreach ($lines as $line) {
            if (preg_match(self::EXP_HEAD, $line)) {
                if ($out) {
                    $out[] = $line; // keeps the two sections apart (a heading is never read as a company)
                }
                $inside = true;
                continue;
            }
            if (preg_match(self::HEADINGS, $line)) {
                $inside = false;
                continue;
            }
            if ($inside && count($out) < $max) {
                $out[] = $line;
            }
        }

        return $out;
    }

    /** The resume without education, project and certificate sections. */
    private function withoutOtherSections(array $lines): array
    {
        $out = [];
        $skip = false;
        foreach ($lines as $line) {
            if (preg_match(self::NOT_JOB_HEAD, $line) || preg_match(self::EDU_HEAD, $line)) {
                $skip = true;
                continue;
            }
            if (preg_match(self::EXP_HEAD, $line) || preg_match(self::HEADINGS, $line)) {
                $skip = false;
            }
            if (!$skip) {
                $out[] = $line;
            }
        }

        return $out;
    }

    /** Experience written in the resume, in months. "Total experience ..." wins over skill wise numbers. */
    private function statedExperience(string $text): ?int
    {
        $num = '(\d{1,2}(?:\.\d{1,2})?)\s*\+?\s*(years?|yrs?|months?)\.?';
        $extra = '(?:\s*(?:,|and|&)?\s*(\d{1,2})\s*\+?\s*months?)?';
        $toMonths = function (array $m): int {
            $isMonth = stripos($m[2], 'month') === 0;

            return $isMonth ? (int) round((float) $m[1]) : (int) round((float) $m[1] * 12) + (int) ($m[3] ?? 0);
        };

        $total = [
            '/\btotal\s+(?:(?:work|professional|it|industry)\s+)?(?:experience|exp)\b\.?\s*(?:of|is)?\s*[:\-\x{2013}]?\s*' . $num . $extra . '/iu',
            '/' . $num . $extra . '\s*(?:of\s+)?(?:total|overall)\s+(?:(?:work|professional|industry)\s+)?(?:experience|exp)\b/iu',
        ];
        foreach ($total as $re) {
            if (preg_match($re, $text, $m)) {
                return $toMonths($m);
            }
        }

        // otherwise the biggest "N years of experience" (smaller ones are usually for a single skill)
        $re = '/' . $num . $extra . '(?:\s*of)?\s*(?:professional\s*)?(?:work\s*)?(?:industry\s*)?(?:experience|exp)\b/iu';
        if (preg_match_all($re, $text, $all, PREG_SET_ORDER)) {
            return max(array_map($toMonths, $all));
        }

        return null;
    }

    /** Months worked according to the job dates. Gaps are not counted, overlapping jobs are counted once. */
    private function datedExperience(array $jobs): ?int
    {
        $now = (int) date('Y') * 12 + (int) date('n'); // the running month counts
        $spans = [];
        foreach ($jobs as $j) {
            if (empty($j['start']['y']) || empty($j['end'])) {
                continue;
            }
            $startOffset = isset($j['start']['m']) ? $j['start']['m'] - 1 : 0;
            $from = $j['start']['y'] * 12 + $startOffset;
            if (isset($j['end']['present'])) {
                $to = $now;
            } elseif (isset($j['end']['m'])) {
                $to = $j['end']['y'] * 12 + $j['end']['m']; // the last month counts too
            } else {
                $to = $j['end']['y'] * 12 + $startOffset; // "2021 - 2024" = 3 years
            }
            $to = min($to, $now);
            if ($to >= $from) {
                $spans[] = [$from, $to];
            }
        }
        if (!$spans) {
            return null;
        }
        sort($spans);
        $sum = 0;
        $end = 0;
        foreach ($spans as [$from, $to]) {
            if ($to > $end) {
                $sum += $to - max($from, $end);
                $end = $to;
            }
        }

        return $sum;
    }

    private function monthNum(string $s): ?int
    {
        $i = array_search(strtolower(substr($s, 0, 3)), ['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec'], true);

        return $i === false ? null : $i + 1;
    }

    private function dateTok(string $t): ?array
    {
        $t = trim($t);
        if (preg_match('/^(?:' . self::NOW . '|date)$/i', $t)) {
            return ['present' => true];
        }
        if (preg_match('/^([A-Za-z]{3,9})\.?,?[\s\-\']*((?:19|20)\d{2})$/', $t, $m) && ($mo = $this->monthNum($m[1]))) {
            return ['y' => (int) $m[2], 'm' => $mo];
        }
        if (preg_match('/^([A-Za-z]{3,9})\.?\s*\'(\d{2})$/', $t, $m) && ($mo = $this->monthNum($m[1]))) {
            $yy = (int) $m[2];

            return ['y' => $yy > 50 ? 1900 + $yy : 2000 + $yy, 'm' => $mo];
        }
        if (preg_match('/^(\d{1,2})[\/\-.]((?:19|20)\d{2})$/', $t, $m) && (int) $m[1] >= 1 && (int) $m[1] <= 12) {
            return ['y' => (int) $m[2], 'm' => (int) $m[1]];
        }
        if (preg_match('/^((?:19|20)\d{2})-(\d{2})(?:-\d{2})?$/', $t, $m) && (int) $m[2] >= 1 && (int) $m[2] <= 12) {
            return ['y' => (int) $m[1], 'm' => (int) $m[2]];
        }
        if (preg_match('/^(\d{1,2})[\/\-.](\d{1,2})[\/\-.]((?:19|20)\d{2})$/', $t, $m)) {
            // day/month/year (Indian format); month/day/year only when the middle number cannot be a month
            $mo = (int) $m[2] <= 12 ? (int) $m[2] : (int) $m[1];
            if ($mo >= 1 && $mo <= 12) {
                return ['y' => (int) $m[3], 'm' => $mo];
            }
        }
        if (preg_match('/^((?:19|20)\d{2})$/', $t, $m)) {
            return ['y' => (int) $m[1]];
        }

        return null;
    }

    private function range(string $block): ?array
    {
        if (!preg_match(self::RANGE, $block, $m)) {
            return null;
        }
        $a = $this->dateTok($m[1]);
        $b = $this->dateTok($m[2]);

        return ($a && $b) ? [$a, $b] : null;
    }

    private function lastDateTok(string $block): ?array
    {
        if (!preg_match_all('/' . self::DT . '/i', $block, $mm) || !$mm[0]) {
            return null;
        }
        foreach (array_reverse($mm[0]) as $s) {
            if ($tok = $this->dateTok($s)) {
                return isset($tok['present']) ? null : $tok;
            }
        }

        return null;
    }

    /** YYYY-MM-DD for <input type=date>. Month/day are filled in when the resume only has a year. */
    private function toIso(?array $tok, bool $end): ?string
    {
        if (!$tok || isset($tok['present']) || !isset($tok['y'])) {
            return null;
        }
        $m = $tok['m'] ?? ($end ? 12 : 1);
        $day = $end ? (int) date('t', mktime(0, 0, 0, $m, 1, $tok['y'])) : 1;

        return sprintf('%04d-%02d-%02d', $tok['y'], $m, $day);
    }

    /** YYYY-MM for <input type=month>. Uses June when the resume only has a year. */
    private function toMonth(?array $tok): ?string
    {
        if (!$tok || isset($tok['present']) || !isset($tok['y'])) {
            return null;
        }

        return sprintf('%04d-%02d', $tok['y'], $tok['m'] ?? 6);
    }

    private function parseDob(string $s): ?string
    {
        $y = $m = $dd = null;
        if (preg_match('/(\d{1,2})[\/\-.](\d{1,2})[\/\-.]((?:19|20)\d{2})/', $s, $x)) {
            [$dd, $m, $y] = [(int) $x[1], (int) $x[2], (int) $x[3]];
        } elseif (preg_match('/((?:19|20)\d{2})-(\d{2})-(\d{2})/', $s, $x)) {
            [$y, $m, $dd] = [(int) $x[1], (int) $x[2], (int) $x[3]];
        } elseif (preg_match('/(\d{1,2})(?:st|nd|rd|th)?[\s\-,]+(' . self::MONTHS . ')[a-z]*\.?[\s\-,]+((?:19|20)\d{2})/i', $s, $x)) {
            [$dd, $m, $y] = [(int) $x[1], $this->monthNum($x[2]), (int) $x[3]];
        }
        if (!$y || !$m || !$dd || !checkdate($m, $dd, $y)) {
            return null;
        }
        if ($y > (int) date('Y') - 14 || $y < 1940) {
            return null;
        }

        return sprintf('%04d-%02d-%02d', $y, $m, $dd);
    }

    private function matchCity(string $s): ?string
    {
        $re = '/\b(' . implode('|', array_map(fn ($c) => preg_quote($c, '/'), self::CITIES)) . ')\b/i';

        return preg_match($re, $s, $m) ? $m[1] : null;
    }

    private function parseAddress(string $addr): array
    {
        $out = [];
        if (preg_match('/(?<!\d)([1-9]\d{2}\s?\d{3})(?!\d)/', $addr, $m)) {
            $out['pincode'] = preg_replace('/\s/', '', $m[1]);
            $addr = str_replace($m[0], '', $addr);
        }
        foreach (self::STATES as $st) {
            $re = '/\b' . preg_quote($st, '/') . '\b/i';
            if (preg_match($re, $addr)) {
                $out['state'] = $st;
                $addr = preg_replace($re, '', $addr, 1);
                break;
            }
        }
        $addr = preg_replace('/\bIndia\b/i', '', $addr);

        $segs = [];
        foreach (preg_split('/[,;\n]+/u', $addr) as $seg) {
            $seg = trim($seg, " \t-.:");
            if ($seg !== '') {
                $segs[] = $seg;
            }
        }
        if (!$segs) {
            return $out;
        }

        $last = end($segs);
        if (count($segs) >= 2 && mb_strlen($last) <= 40 && !preg_match('/\d/', $last)) {
            $out['city'] = $last;
            array_pop($segs);
        } elseif (count($segs) === 1 && ($c = $this->matchCity($segs[0])) !== null && strcasecmp($c, $segs[0]) === 0) {
            $out['city'] = $c;
            $segs = [];
        }
        if ($segs) {
            $out['address_line1'] = mb_substr(implode(', ', array_slice($segs, 0, 2)), 0, 255);
            $rest = array_slice($segs, 2);
            if ($rest) {
                $out['address_line2'] = mb_substr(implode(', ', $rest), 0, 255);
            }
        }

        return $out;
    }

    /* ---------------- jobs ---------------- */

    private function cleanDates(string $v): string
    {
        $v = preg_replace('/\s*[\(\[]?\s*(?:(?:' . self::MONTHS . ')[a-z]*\.?\s+)?(?:19|20)\d{2}.*$/i', '', $v);

        return trim($v, " \t-|,:\xE2\x80\x93\xE2\x80\x94");
    }

    /** Date range inside one line: start, end and the rest of the line without the dates. */
    private function rangeIn(string $line): ?array
    {
        if (!preg_match(self::RANGE, $line, $m, PREG_OFFSET_CAPTURE)) {
            // "Since June 2022" at the end of a line means: still working there
            if (!preg_match(self::BUL, $line)
                && preg_match('/\b(?:since|w\.?e\.?f\.?)\s+(' . self::DT . ')\s*\)?\s*$/iu', $line, $s, PREG_OFFSET_CAPTURE)
                && ($a = $this->dateTok($s[1][0]))) {
                return ['start' => $a, 'end' => ['present' => true], 'rest' => trim(substr($line, 0, $s[0][1]))];
            }

            return null;
        }
        $a = $this->dateTok($m[1][0]);
        $b = $this->dateTok($m[2][0]);
        if (!$a || !$b) {
            return null;
        }
        $rest = substr($line, 0, $m[0][1]) . ' ' . substr($line, $m[0][1] + strlen($m[0][0]));

        return ['start' => $a, 'end' => $b, 'rest' => trim($rest)];
    }

    /** Splits "Role | Company, City" style text into clean pieces (dates and noise removed). */
    private function jobParts(string $s): array
    {
        $s = (string) preg_replace('/\b(?:duration|period|tenure|dates?)\s*:/i', ' ', $s);
        $pieces = preg_split('/\s+(?:at|@)\s+|\s*\|\s*|\s+[\-\x{2013}\x{2014}]\s+|,\s+/u', $s);
        $parts = [];
        foreach (($pieces ?: []) as $p) {
            $p = (string) preg_replace('/\(?\b(?:19|20)\d{2}\b\)?/', ' ', $p);
            $p = (string) preg_replace('/^[\s\-|,:;()\[\]\x{2013}\x{2014}]+|[\s\-|,:;()\[\]\x{2013}\x{2014}]+$/u', '', $p);
            $p = trim((string) preg_replace(self::LABEL, '', $p));
            if (mb_strlen($p) < 2 || mb_strlen($p) > 90) {
                continue;
            }
            if (preg_match('/^(?:' . self::NOW . '|date)$/i', $p) || preg_match(self::SKIP_PART, $p)) {
                continue;
            }
            $parts[] = $p;
        }

        return $parts;
    }

    private function isPlace(string $p): bool
    {
        $c = $this->matchCity($p);
        if ($c !== null && strcasecmp($c, $p) === 0) {
            return true;
        }
        foreach (self::STATES as $st) {
            if (strcasecmp($st, $p) === 0) {
                return true;
            }
        }

        return false;
    }

    private function isRolePart(string $p): bool
    {
        if (mb_strlen($p) > 60 || str_word_count($p) > 8 || !preg_match(self::ROLE_WORDS, $p)) {
            return false;
        }
        if (!preg_match(self::COMPANY_HINT, $p)) {
            return true;
        }
        // "Customer Services Executive" is a role, "Developer Solutions Pvt Ltd" is a company
        $w = preg_split('/\s+/', trim($p));

        return (bool) preg_match(self::ROLE_WORDS, (string) end($w));
    }

    /** Can this line be the role / company line of a job (not a bullet, not a sentence, not a date line)? */
    private function headerLike(string $line): bool
    {
        if (preg_match(self::BUL, $line) || preg_match(self::HEADINGS, $line) || preg_match(self::EXP_HEAD, $line)
            || mb_strlen($line) > 90 || $this->rangeIn($line)) {
            return false;
        }
        if (preg_match('/:$/', $line)) {
            return false;
        }
        if (preg_match('/\.$/', $line) && str_word_count($line) > 7) {
            return false;
        }
        if (preg_match('/^\p{Ll}/u', $line) && str_word_count($line) > 3) {
            return false;
        }

        return true;
    }

    /** "Software Engineer Zensar Technologies" (no separator, e.g. from a PDF) -> ['Software Engineer', 'Zensar Technologies'] */
    private function splitRoleCompany(string $p): ?array
    {
        if (str_word_count($p) < 3 || !preg_match(self::ROLE_WORDS, $p)) {
            return null;
        }
        if (!preg_match('/^(.{3,60}\b(?:' . self::ROLE_LIST . ')\b(?:\s+(?:I{1,3}|IV|V|\d))?)\s+(\S.{1,60})$/i', $p, $m)) {
            return null;
        }

        return $this->isRolePart($m[1]) ? [trim($m[1]), trim($m[2])] : null;
    }

    private function readJobParts(array $parts, int $idx, ?string &$role, array &$companies, ?string &$location, array &$took): void
    {
        $expanded = [];
        foreach ($parts as $p) {
            $sp = (!$this->isRolePart($p) && !$this->isPlace($p)) ? $this->splitRoleCompany($p) : null;
            if ($sp) {
                $expanded[] = $sp[0];
                $expanded[] = $sp[1];
            } else {
                $expanded[] = $p;
            }
        }
        foreach ($expanded as $p) {
            if ($this->isPlace($p)) {
                if ($location === null) {
                    $location = $p;
                }
                continue;
            }
            if ($this->isRolePart($p)) {
                if ($role === null) {
                    $role = $p;
                    $took[] = $idx;
                }
                continue;
            }
            $companies[] = $p;
            $took[] = $idx;
        }
    }

    private function latestJob(array $jobs): int
    {
        $best = 0;
        $bestKey = -1;
        foreach ($jobs as $idx => $j) {
            $k = -1;
            if ($j['end'] && isset($j['end']['y'])) {
                $k = $j['end']['y'] * 12 + ($j['end']['m'] ?? 12);
            } elseif ($j['start'] && isset($j['start']['y'])) {
                $k = $j['start']['y'] * 12 + ($j['start']['m'] ?? 1);
            }
            if ($k > $bestKey) {
                $bestKey = $k;
                $best = $idx;
            }
        }

        return $best;
    }

    /**
     * Finds every job by its date range ("Jan 2023 - Present"), then reads the role and the company from the
     * same line, the lines above or the line below. Works for "Role | Company | dates", "Company + dates, Role below",
     * "Role / Company / dates" and similar layouts.
     *
     * @return array<int, array{role:string, company:string, location:?string, start:?array, end:?array}>
     */
    private function parseJobs(array $win, bool $needRole = false): array
    {
        $jobs = [];
        $used = [];
        $n = count($win);

        for ($i = 0; $i < $n && count($jobs) < 8; $i++) {
            if (isset($used[$i]) || preg_match(self::BUL, $win[$i]) || mb_strlen($win[$i]) > 160) {
                continue;
            }
            $r = $this->rangeIn($win[$i]);
            // a full sentence that mentions years is a description, not a job line
            if (!$r || (preg_match('/\.$/', $win[$i]) && str_word_count($win[$i]) > 10)) {
                continue;
            }

            $role = null;
            $companies = [];
            $location = null;
            $took = [$i];

            $this->readJobParts($this->jobParts($r['rest']), $i, $role, $companies, $location, $took);
            for ($k = 1; $k <= 2 && ($role === null || !$companies); $k++) {
                $j = $i - $k;
                if ($j < 0 || isset($used[$j]) || !$this->headerLike($win[$j])) {
                    break;
                }
                $this->readJobParts($this->jobParts($win[$j]), $j, $role, $companies, $location, $took);
            }
            if (($role === null || !$companies) && $i + 1 < $n && !isset($used[$i + 1]) && $this->headerLike($win[$i + 1])) {
                $this->readJobParts($this->jobParts($win[$i + 1]), $i + 1, $role, $companies, $location, $took);
            }

            $company = null;
            foreach ($companies as $c) {
                if (preg_match(self::COMPANY_HINT, $c)) {
                    $company = $c;
                    break;
                }
            }
            if ($company === null && $companies) {
                $company = $companies[0];
            }
            if (!$needRole && $role === null && count($companies) >= 2) {
                foreach ($companies as $c) {
                    if ($c !== $company) {
                        $role = $c;
                        break;
                    }
                }
            }
            if (($company === null && $role === null) || ($needRole && ($role === null || $company === null))) {
                continue;
            }

            $took = array_unique($took);
            if ($needRole) {
                // whole-resume fallback: never turn an education line into a job
                $txt = implode(' ', array_map(fn ($t) => $win[$t], $took));
                if ($this->isEduLevelLine($txt) || preg_match('/\b(?:University|College|Institute|School|Academy|Vidyalaya)\b/i', $txt)) {
                    continue;
                }
            }
            foreach ($took as $t) {
                $used[$t] = true;
            }
            if ($location === null) {
                $location = $this->matchCity(implode(' ', array_map(fn ($t) => $win[$t], $took)));
            }

            $jobs[] = [
                'role' => (string) $role, 'company' => (string) $company, 'location' => $location,
                'start' => $r['start'], 'end' => $r['end'],
            ];
        }

        return $jobs;
    }

    /** Older fallback: only "Role at Company" lines, with or without dates. */
    private function parseJobsLoose(array $win): array
    {
        $jobs = [];
        $fallback = null;
        $n = count($win);

        for ($i = 0; $i < $n && count($jobs) < 6; $i++) {
            $line = $win[$i];
            if (mb_strlen($line) > 140 || preg_match(self::BUL, $line)) {
                continue;
            }
            $found = $this->roleCompany($line, $win[$i + 1] ?? null);
            if (!$found) {
                continue;
            }
            $block = implode(' ', array_slice($win, $i, 4));
            $location = $found['location'] ?? $this->matchCity($block);
            $range = $this->range($block);

            if ($range) {
                $jobs[] = [
                    'role' => $found['role'], 'company' => $found['company'], 'location' => $location,
                    'start' => $range[0], 'end' => $range[1],
                ];
            } elseif ($fallback === null) {
                $fallback = [
                    'role' => $found['role'], 'company' => $found['company'], 'location' => $location,
                    'start' => null, 'end' => preg_match(self::PRESENT, $block) ? ['present' => true] : null,
                ];
            }
            $i += $found['used'] - 1;
        }

        if (!$jobs && $fallback) {
            $jobs[] = $fallback;
        }

        return $jobs;
    }

    private function roleCompany(string $line, ?string $next): ?array
    {
        $parts = [];
        foreach (preg_split('/\s+(?:at|@)\s+|\s*\|\s*|\s+[\-\x{2013}\x{2014}]\s+|,\s+/u', $line) as $p) {
            $p = trim($p);
            if ($p !== '') {
                $parts[] = $p;
            }
        }

        $location = null;
        $keep = [];
        foreach ($parts as $p) {
            if (preg_match('/(?:19|20)\d{2}/', $p) || preg_match(self::PRESENT, $p)) {
                continue;
            }
            $c = $this->matchCity($p);
            if ($c !== null && strcasecmp($c, $p) === 0) {
                $location = $p;
                continue;
            }
            $keep[] = $p;
        }

        if (count($keep) >= 2) {
            [$p0, $p1] = [$keep[0], $keep[1]];
            if (preg_match(self::ROLE_WORDS, $p0)) {
                return ['role' => $p0, 'company' => $p1, 'location' => $location, 'used' => 1];
            }
            if (preg_match(self::ROLE_WORDS, $p1)) {
                return ['role' => $p1, 'company' => $p0, 'location' => $location, 'used' => 1];
            }

            return null;
        }

        if (count($keep) === 1 && preg_match(self::ROLE_WORDS, $keep[0]) && str_word_count($keep[0]) <= 6 && $next !== null) {
            $c = $this->cleanDates($next);
            if ($c !== '' && mb_strlen($c) <= 60 && !preg_match(self::BUL, $next) && !preg_match(self::ROLE_WORDS, $c)) {
                if (preg_match('/^(.*?),\s*([A-Za-z ]+)$/u', $c, $mm) && $this->matchCity($mm[2]) !== null) {
                    $c = trim($mm[1]);
                    $location = trim($mm[2]);
                }

                return ['role' => $keep[0], 'company' => $c, 'location' => $location, 'used' => 2];
            }
        }

        return null;
    }

    private function institution(array $lines, int $idx): ?string
    {
        foreach ([$idx, $idx + 1, $idx - 1, $idx + 2] as $i) {
            if (!isset($lines[$i])) {
                continue;
            }
            if (preg_match('/([A-Z][\p{L}&.\' \-]{2,80}?(?:University|Institute|College|Vidyalaya|Mahavidyalaya|Vishwavidyalaya|Polytechnic|Academy|School)[\p{L}&.\' \-]{0,40})/u', $lines[$i], $m)) {
                return trim(preg_replace('/^.*\b(?:from|at)\s+/i', '', $m[1]));
            }
        }

        return null;
    }

    private function isEduLevelLine(string $line): bool
    {
        return (bool) (preg_match(self::PG_RE, $line) || preg_match(self::UG_RE, $line)
            || preg_match(self::HS12_RE, $line) || preg_match(self::HS10_RE, $line));
    }

    /** The education line plus the lines below it (dates are often on the 2nd or 3rd line), until the next level starts. */
    private function eduBlock(array $lines, int $i, string $levelRe): string
    {
        $block = $lines[$i];
        for ($k = 1; $k <= 3; $k++) {
            if (!isset($lines[$i + $k])) {
                break;
            }
            $line = $lines[$i + $k];
            // stop when the next education level starts (a line of the same level still belongs to this block)
            if ($this->isEduLevelLine($line) && !preg_match($levelRe, $line)) {
                break;
            }
            $block .= ' ' . $line;
        }

        return $block;
    }

    private function courseName(string $raw): string
    {
        $raw = trim($raw);
        $key = strtolower((string) preg_replace('/[^A-Za-z]/', '', $raw));
        if (isset(self::COURSE_NAMES[$key])) {
            return self::COURSE_NAMES[$key];
        }

        return (string) (preg_match('/^(?:Bachelor|Master)/i', $raw) ? preg_replace('/\s+/', ' ', $raw) : preg_replace('/\s+/', '', $raw));
    }

    /** "in Computer Science", "(Computer Science)", "- Computer Science" right after the course name. */
    private function specializationFrom(string $rest): ?string
    {
        if (!preg_match('/^\s*(?:\(\s*([A-Za-z][A-Za-z &]{2,40}?)\s*\)|in\s+([A-Za-z][A-Za-z &]{2,40})|[\-\x{2013}\x{2014},:|]\s*([A-Za-z][A-Za-z &]{2,40})|([A-Z][A-Za-z &]{2,40}))/u', $rest, $sm)) {
            return null;
        }
        $spec = trim(($sm[1] ?? '') ?: (($sm[2] ?? '') ?: (($sm[3] ?? '') ?: ($sm[4] ?? ''))));
        $spec = trim((string) preg_replace('/\b(?:from|at|with|under)\b.*$/i', '', $spec));
        if (mb_strlen($spec) < 3 || preg_match('/University|College|Institute|Vidyalaya|Polytechnic|School|Academy|board/i', $spec)) {
            return null;
        }
        // a bare month name ("May", "June") is a date, not a specialization
        if (preg_match('/^(?:Jan(?:uary)?|Feb(?:ruary)?|Mar(?:ch)?|Apr(?:il)?|May|June?|July?|Aug(?:ust)?|Sep(?:t(?:ember)?)?|Oct(?:ober)?|Nov(?:ember)?|Dec(?:ember)?)\.?$/i', $spec)) {
            return null;
        }

        return $spec;
    }
}
