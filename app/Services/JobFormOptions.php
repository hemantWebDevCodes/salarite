<?php

namespace App\Services;

/**
 * Dropdown / suggestion lists for the Create Job form.
 * DATABASE JODNE KE LIYE har method ko apni table se bhar dein (sirf string array return hona chahiye).
 */
class JobFormOptions
{
    public const JOB_FOR = ['experience' => 'Experience', 'intern' => 'Intern', 'fresher' => 'Fresher'];

    public static function employmentTypes(): array
    {
        return ['Full Time', 'Part Time', 'Contract', 'Internship', 'Freelance'];
    }

    public static function workplaceTypes(): array
    {
        return ['On-site', 'Remote', 'Hybrid'];
    }

    public static function industries(): array
    {
        return ['IT Services', 'Software Product', 'Banking and Finance', 'Education', 'Healthcare', 'Manufacturing', 'Retail', 'Real Estate', 'Marketing and Advertising', 'Hospitality', 'Logistics', 'Staffing and Recruitment'];
    }

    public static function functionalAreas(): array
    {
        return ['Engineering', 'Sales and Business Development', 'Marketing', 'Human Resources', 'Finance and Accounts', 'Operations', 'Customer Support', 'Design', 'Administration', 'Data and Analytics'];
    }

    public static function roles(): array
    {
        return ['Software Developer', 'Sales Executive', 'HR Executive', 'Accountant', 'Customer Support Executive', 'Digital Marketing Executive', 'Graphic Designer', 'Data Analyst', 'Business Development Executive', 'Operations Executive', 'Office Administrator'];
    }

    public static function qualifications(): array
    {
        return ['10th Pass', '12th Pass', 'Diploma', 'Graduate', 'Post Graduate', 'MBA', 'B.Tech / B.E.', 'M.Tech / M.E.', 'Any'];
    }

    public static function noticePeriods(): array
    {
        return ['Immediate joiner', 'Up to 15 days', 'Up to 1 month', 'Up to 2 months', 'Up to 3 months'];
    }

    public static function cities(): array
    {
        return ['Jaipur', 'Delhi NCR', 'Mumbai', 'Bengaluru', 'Hyderabad', 'Pune', 'Chennai', 'Kolkata', 'Ahmedabad', 'Chandigarh', 'Indore', 'Lucknow', 'Remote'];
    }

    /** Suggestions only: the employer can still type any title / skill. */
    public static function titleSuggestions(): array
    {
        return ['Data Analyst', 'Sales Executive', 'HR Executive', 'Software Developer', 'Accountant', 'Customer Support Executive', 'Digital Marketing Executive', 'Graphic Designer'];
    }

    public static function skillSuggestions(): array
    {
        return ['Communication', 'MS Excel', 'English', 'Sales', 'Lead Generation', 'Recruitment', 'Tally', 'SQL', 'Python', 'JavaScript', 'PHP', 'Laravel', 'SEO', 'Social Media', 'Photoshop', 'Customer Service', 'Negotiation', 'Data Analysis'];
    }

    public static function years(): array
    {
        return range(0, 30);
    }

    public static function months(): array
    {
        return range(0, 11);
    }
}
