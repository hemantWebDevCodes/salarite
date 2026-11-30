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
    private const MON = '(?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\.?,?\s+';
    private const DT = '(?:' . self::MON . '|\d{1,2}[\/\-.])?(?:19|20)\d{2}';
    private const RANGE = '/(' . self::DT . ')\s*(?:-|\x{2013}|\x{2014}|to|till|until)\s*(' . self::DT . '|present|current|till\s+date|ongoing|now)/iu';
    private const BUL = '/^[\x{2022}\x{25CF}\x{25AA}\-\*]/u';
    private const PRESENT = '/\b(?:present|current|till\s+date|ongoing)\b/i';

    private const ROLE_WORDS = '/\b(developer|engineer|designer|manager|analyst|executive|intern|consultant|lead|architect|administrator|officer|specialist|associate|tester|programmer|accountant|recruiter|writer|editor|coordinator|supervisor|teacher|trainer)\b/i';

    private const HEADINGS = '/^(?:summary|profile|objective|career\s+objective|professional\s+summary|experience|work\s+experience|professional\s+experience|employment(?:\s+history)?|work\s+history|education(?:al)?(?:\s+qualifications?|\s+details)?|academic(?:s|\s+qualifications?)?|qualifications?|skills?|technical\s+skills|key\s+skills|projects?|certifications?|certificates?|courses?|trainings?|achievements?|awards?|languages?(?:\s+known)?|interests?|hobbies|declaration|personal\s+(?:details|information|profile|data)|references?|strengths)\s*:?$/i';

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
        $expLines = $this->section($lines, '/^(?:work\s+experience|professional\s+experience|employment(?:\s+history)?|work\s+history|experience)\s*:?$/i', 70);
        $jobs = $this->parseJobs($expLines);

        if (preg_match('/(\d{1,2}(?:\.\d{1,2})?)\s*\+?\s*(?:years?|yrs?)\b(?:\s*of)?\s*(?:total\s*)?(?:professional\s*)?(?:work\s*)?(?:experience|exp)/i', $text, $m)) {
            $years = (float) $m[1];
            if ($years >= 0 && $years <= 60) {
                $d['experience_years'] = (int) floor($years);
                $d['experience_months'] = (int) round(($years - floor($years)) * 12);
            }
        }

        if ($jobs) {
            $d['work_status'] = 'experienced';
            $currentIdx = null;
            foreach ($jobs as $idx => $j) {
                if ($j['end'] && isset($j['end']['present'])) {
                    $currentIdx = $idx;
                    break;
                }
            }
            if ($currentIdx !== null) {
                $d['company'] = $jobs[$currentIdx]['company'];
                $d['job_role'] = $jobs[$currentIdx]['role'];
            } else {
                $d['currently_employed'] = '0';
            }
            $prev = [];
            foreach ($jobs as $idx => $j) {
                if ($idx === $currentIdx) {
                    continue;
                }
                $prev[] = array_filter([
                    'company'    => $j['company'],
                    'role'       => $j['role'],
                    'location'   => $j['location'],
                    'start_date' => $this->toIso($j['start'], false),
                    'end_date'   => $this->toIso($j['end'], true),
                ]);
            }
            if ($prev) {
                $d['employment'] = array_slice($prev, 0, 5);
            }

            // total experience from the job dates (only when the resume does not state it)
            if (!isset($d['experience_years'])) {
                $s = $e = null;
                foreach ($jobs as $j) {
                    if (!$j['start'] || !isset($j['start']['y'])) {
                        continue;
                    }
                    $si = $j['start']['y'] * 12 + ($j['start']['m'] ?? 1);
                    $s = $s === null ? $si : min($s, $si);
                    if ($j['end'] && isset($j['end']['present'])) {
                        $ei = (int) date('Y') * 12 + (int) date('n');
                    } elseif ($j['end'] && isset($j['end']['y'])) {
                        $ei = $j['end']['y'] * 12 + ($j['end']['m'] ?? 12);
                    } else {
                        continue;
                    }
                    $e = $e === null ? $ei : max($e, $ei);
                }
                if ($s !== null && $e !== null && $e > $s && ($e - $s) <= 60 * 12) {
                    $d['experience_years'] = intdiv($e - $s, 12);
                    $d['experience_months'] = ($e - $s) % 12;
                }
            }
        } elseif (isset($d['experience_years']) && $d['experience_years'] > 0) {
            $d['work_status'] = 'experienced';
        } elseif (preg_match('/\bfresher\b/i', $text)) {
            $d['work_status'] = 'fresher';
        }

        /* ---- education ---- */
        $eduLines = $this->section($lines, '/^(?:education(?:al)?(?:\s+qualifications?|\s+details)?|academic(?:s|\s+qualifications?)?|qualifications?)\s*:?$/i', 40) ?: $lines;

        // school (12th preferred, else 10th)
        $schoolIdx = null;
        foreach ([
            '/\b(?:12th|XII|senior\s+secondary|higher\s+secondary|HSC|intermediate|class\s*(?:12|XII))\b/i',
            '/\b(?:10th|secondary|SSC|matriculation|high\s+school|class\s*(?:10|X))\b/i',
        ] as $re) {
            foreach ($eduLines as $i => $line) {
                if (preg_match($re, $line)) {
                    $schoolIdx = $i;
                    break 2;
                }
            }
        }
        if ($schoolIdx !== null) {
            $block = implode(' ', array_slice($eduLines, $schoolIdx, 2));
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
        $levels = [
            'pg' => '/\b(M\.?\s?Tech|MTech|M\.?\s?Sc|MSc|MBA|MCA|PGDM|M\.?\s?Com|MCom|Masters?\s+of\s+[A-Za-z]+(?:\s+[A-Za-z]+)?)/',
            'ug' => '/\b(B\.?\s?Tech|BTech|B\.?\s?Sc|BSc|B\.?\s?Com|BCom|BBA|BCA|B\.?\s?Des|Diploma|Bachelors?\s+of\s+[A-Za-z]+(?:\s+[A-Za-z]+)?)/',
        ];
        foreach ($levels as $key => $re) {
            foreach ($eduLines as $i => $line) {
                if (!preg_match($re, $line, $m, PREG_OFFSET_CAPTURE)) {
                    continue;
                }
                $raw = $m[1][0];
                $edu = ['course' => preg_match('/^(?:Bachelor|Master)/', $raw) ? preg_replace('/\s+/', ' ', $raw) : preg_replace('/\s+/', '', $raw)];

                $rest = substr($line, $m[1][1] + strlen($raw));
                if (preg_match('/^\s*(?:\(\s*([A-Za-z][A-Za-z &]{2,40}?)\s*\)|in\s+([A-Za-z][A-Za-z &]{2,40})|[\-\x{2013},:]\s*([A-Za-z][A-Za-z &]{2,40}))/u', $rest, $sm)) {
                    $spec = trim($sm[1] ?: ($sm[2] ?? '') ?: ($sm[3] ?? ''));
                    if ($spec !== '' && !preg_match('/University|College|Institute|Vidyalaya|Polytechnic|board/i', $spec)) {
                        $edu['specialization'] = trim(preg_replace('/\b(?:from|at)\b.*$/i', '', $spec));
                    }
                }
                if ($inst = $this->institution($eduLines, $i)) {
                    $edu['university'] = $inst;
                }

                $block = implode(' ', array_slice($eduLines, $i, 2));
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

    private function monthNum(string $s): ?int
    {
        $i = array_search(strtolower(substr($s, 0, 3)), ['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec'], true);

        return $i === false ? null : $i + 1;
    }

    private function dateTok(string $t): ?array
    {
        $t = trim($t);
        if (preg_match('/^(?:present|current|till\s+date|ongoing|now)$/i', $t)) {
            return ['present' => true];
        }
        if (preg_match('/^([A-Za-z]{3,9})\.?,?\s+((?:19|20)\d{2})$/', $t, $m) && ($mo = $this->monthNum($m[1]))) {
            return ['y' => (int) $m[2], 'm' => $mo];
        }
        if (preg_match('/^(\d{1,2})[\/\-.]((?:19|20)\d{2})$/', $t, $m) && (int) $m[1] >= 1 && (int) $m[1] <= 12) {
            return ['y' => (int) $m[2], 'm' => (int) $m[1]];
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

    /** @return array<int, array{role:string, company:string, location:?string, start:?array, end:?array}> */
    private function parseJobs(array $win): array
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
        foreach ([$idx, $idx + 1, $idx - 1] as $i) {
            if (!isset($lines[$i])) {
                continue;
            }
            if (preg_match('/([A-Z][\p{L}&.\' \-]{2,80}?(?:University|Institute|College|Vidyalaya|Polytechnic)[\p{L}&.\' \-]{0,40})/u', $lines[$i], $m)) {
                return trim(preg_replace('/^.*\b(?:from|at)\s+/i', '', $m[1]));
            }
        }

        return null;
    }
}
