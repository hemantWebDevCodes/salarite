<?php

namespace App\Services;

/**
 * Candidate job listings (demo data).
 * Database / API aane par sirf all() aur find() badalna hai.
 */
class JobCatalog
{
    public function all(): array
    {
        return [
            ['id'=>1,'company'=>'TechNova Solutions','exp_min'=>1,'exp_max'=>3,'sal_min'=>400000,'sal_max'=>700000,'days'=>2,'vacancies'=>5,'title'=>'Frontend Developer','type'=>'Full Time','work'=>'On-site','location'=>'Jaipur, Rajasthan','salary'=>'₹4L – 7L / year','posted'=>'2 days ago','level'=>'1–3 years','skills'=>['React.js','JavaScript','CSS','Bootstrap'],'icon'=>'bi-code-slash','tone'=>'violet'],
            ['id'=>2,'company'=>'CodeCraft Labs','exp_min'=>2,'exp_max'=>4,'sal_min'=>500000,'sal_max'=>800000,'days'=>3,'vacancies'=>3,'title'=>'Laravel Developer','type'=>'Full Time','work'=>'Remote','location'=>'Remote','salary'=>'₹5L – 8L / year','posted'=>'3 days ago','level'=>'2–4 years','skills'=>['Laravel','PHP','MySQL','REST API'],'icon'=>'bi-layers','tone'=>'rose'],
            ['id'=>3,'company'=>'PixelWorks Studio','exp_min'=>0,'exp_max'=>0,'sal_min'=>144000,'sal_max'=>216000,'days'=>5,'vacancies'=>10,'title'=>'React Developer (Intern)','type'=>'Internship','work'=>'Hybrid','location'=>'Jaipur, Rajasthan','salary'=>'₹12K – 18K / month','posted'=>'5 days ago','level'=>'Fresher','skills'=>['React.js','JavaScript','Redux'],'icon'=>'bi-braces','tone'=>'cyan'],
            ['id'=>4,'company'=>'Webzy Infotech','exp_min'=>1,'exp_max'=>2,'sal_min'=>300000,'sal_max'=>500000,'days'=>7,'vacancies'=>2,'title'=>'PHP Developer','type'=>'Full Time','work'=>'On-site','location'=>'Jaipur, Rajasthan','salary'=>'₹3L – 5L / year','posted'=>'1 week ago','level'=>'1–2 years','skills'=>['PHP','Laravel','MySQL'],'icon'=>'bi-filetype-php','tone'=>'blue'],
            ['id'=>5,'company'=>'DesignHive Creative','exp_min'=>2,'exp_max'=>3,'sal_min'=>300000,'sal_max'=>480000,'days'=>7,'vacancies'=>1,'title'=>'UI/UX Designer','type'=>'Contract','work'=>'Remote','location'=>'Remote','salary'=>'₹25K – 40K / month','posted'=>'1 week ago','level'=>'2–3 years','skills'=>['Figma','Wireframing','Prototyping'],'icon'=>'bi-palette','tone'=>'orange'],
            ['id'=>6,'company'=>'BrightPath Digital','exp_min'=>0,'exp_max'=>0,'sal_min'=>180000,'sal_max'=>264000,'days'=>14,'vacancies'=>4,'title'=>'Junior Web Developer','type'=>'Part Time','work'=>'Hybrid','location'=>'Jaipur, Rajasthan','salary'=>'₹15K – 22K / month','posted'=>'2 weeks ago','level'=>'Fresher','skills'=>['HTML','CSS','JavaScript'],'icon'=>'bi-window','tone'=>'green'],
        ];
    }

    public function find(int $id): ?array
    {
        return collect($this->all())->firstWhere('id', $id);
    }
}
