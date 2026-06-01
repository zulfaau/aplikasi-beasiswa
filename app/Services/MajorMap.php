<?php

namespace App\Services;

/**
 * Bilingual Major/Jurusan Mapping
 *
 * Maps user input (Indonesian or English) to all possible aliases
 * that may appear in the `jurusan` column of the scholarships table.
 *
 * Based on task.md Section 4 + actual database values.
 */
class MajorMap
{
    /**
     * Canonical map: key = normalized Indonesian name, values = all DB aliases (ID + EN).
     */
    private static array $map = [
        'informatika' => [
            'Informatika', 'Teknik Informatika', 'Informatics',
            'Computer Science', 'Ilmu Komputer', 'Ilmu Komputasi',
            'Information Technology', 'Teknologi Informasi', 'Sistem Informasi',
            'Software Engineering', 'Rekayasa Perangkat Lunak',
            'Computer and Information Science', 'Computer and Information Technology',
            'Computer Science and Technology',
        ],
        'teknik' => [
            'Teknik', 'Engineering', 'Teknik Sipil', 'Civil Engineering',
            'Teknik Mesin', 'Mechanical Engineering', 'Teknik Elektro', 'Electrical Engineering',
            'Teknik Kimia', 'Chemical Engineering', 'Teknik Lingkungan', 'Environmental Engineering',
            'Teknik Biomedis', 'Biomedical Engineering', 'Teknik Komputer', 'Computer Engineering',
            'Teknik Dirgantara', 'Aerospace Engineering', 'Teknik Elektronika',
            'Teknik Robotika', 'Teknik Pertambangan', 'Teknik Perminyakan',
            'Industrial and System Engineering', 'Industrial Engineering',
            'Engineering Systems and Management',
        ],
        'kedokteran' => [
            'Kedokteran', 'Medicine', 'Medical', 'Ilmu Kedokteran',
            'Kedokteran Hewan', 'Veterinary', 'Kedokteran Gigi', 'Dentistry',
            'Bachelor of Medicine and Bachelor of Surgery',
        ],
        'hukum' => [
            'Hukum', 'Law', 'Legal Studies', 'Hukum dan Studi Hukum',
            'Ilmu Hukum', 'Hukum dan Keadilan', 'Hukum dan Ilmu Politik',
        ],
        'ekonomi' => [
            'Ekonomi', 'Economics', 'Ekonomi Pembangunan',
            'Development Economics', 'International Economics and Trade',
            'Business Economics', 'Economics and Finance',
        ],
        'pertanian' => [
            'Pertanian', 'Agriculture', 'Agribusiness', 'Agroteknologi',
            'Ilmu Pertanian', 'Studi Pertanian', 'Agribisnis',
            'Agricultural Studies', 'Pertanian Berkelanjutan',
        ],
        'psikologi' => [
            'Psikologi', 'Psychology', 'Ilmu Psikologi', 'Psikologi Klinis',
            'Clinical Psychology', 'Cognitive Neuroscience',
        ],
        'sastra' => [
            'Sastra', 'Literature', 'English Literature', 'Bahasa dan Budaya',
            'English Language and Linguistics', 'Linguistik', 'Linguistics',
            'French Studies', 'Spanish Studies', 'Japanese Studies',
            'Korean Studies', 'Chinese Studies', 'Latin American Studies',
            'Comparative Literatures', 'Modern Language',
        ],
        'manajemen' => [
            'Manajemen', 'Management', 'Manajemen Bisnis', 'Business Management',
            'Administrasi Bisnis', 'Business Administration',
            'Manajemen Keuangan', 'Financial Management',
            'Manajemen Sumber Daya Manusia', 'Human Resource Management',
            'Manajemen Rantai Pasok dan Logistik', 'Supply Chain Management',
            'Manajemen Konstruksi', 'Construction Management',
            'Manajemen Teknik', 'Engineering Management',
            'Global Business Administration',
        ],
        'akuntansi' => [
            'Akuntansi', 'Accounting', 'Akuntansi Profesional',
            'Professional Accounting', 'Corporate Finance',
        ],
        'kimia' => [
            'Kimia', 'Chemistry', 'Biochemistry', 'Ilmu Kimia', 'Bioteknologi', 'Biotechnology',
        ],
        'biologi' => [
            'Biologi', 'Biology', 'Ilmu Biologi', 'Ilmu Biomedis', 'Biomedical Science',
            'Molecular Biology', 'Microbiology', 'Genetics', 'Marine Biology',
            'Ilmu Kehidupan', 'Life Sciences', 'Biorekayasa', 'Bioengineering',
        ],
        'fisika' => [
            'Fisika', 'Physics', 'Applied Physics', 'Fisika Terapan',
        ],
        'matematika' => [
            'Matematika', 'Mathematics', 'Mathematical Science', 'Statistika', 'Statistics',
            'Actuarial Science', 'Applied Mathematics',
        ],
        'komunikasi' => [
            'Komunikasi', 'Communication', 'Studi Komunikasi', 'Communication Studies',
            'Media studies', 'Jurnalistik', 'Journalism', 'Public Relations',
            'Advertising', 'Media Communication',
        ],
        'seni' => [
            'Seni', 'Arts', 'Art', 'Seni Rupa', 'Fine Arts', 'Seni Visual', 'Visual Arts',
            'Desain', 'Design', 'Desain Grafis', 'Graphic Design',
            'Desain Interior', 'Interior Design', 'Desain Produk', 'Product Design',
            'Animasi', 'Animation', 'Film Studies', 'Film and Television',
            'Musik', 'Music', 'Dance', 'Teater', 'Theater Arts',
            'Penulisan Kreatif', 'Creative Writing', 'Multimedia',
            'Creative Media and Game Technologies', 'Game Studies',
        ],
        'pendidikan' => [
            'Pendidikan', 'Education', 'Ilmu Pendidikan', 'Elementary Education',
            'English Education', 'Pendidikan Anak Usia Dini',
            'Early Childhood Education', 'Special Education',
            'Manajemen Pendidikan Tinggi',
        ],
        'politik' => [
            'Ilmu Politik', 'Political Science', 'Politics', 'Kebijakan Publik',
            'Public Policy', 'Administrasi Publik', 'Public Administration',
            'Hubungan Internasional', 'International Relations', 'International Studies',
            'International politics and economics',
        ],
        'geografi' => [
            'Geografi', 'Geography', 'Geografi Lingkungan', 'Geology', 'Geoscience',
            'Geological Engineering', 'Geophysics', 'Earth System Science',
            'Earth and Planetary Sciences', 'Ilmu Kebumian',
        ],
        'lingkungan' => [
            'Ilmu Lingkungan', 'Environmental Science', 'Environmental Management',
            'Studi Lingkungan', 'Environmental Studies', 'Sustainability Science',
            'Teknik Lingkungan', 'Environmental Engineering',
            'Environmental Science and Engineering',
        ],
        'sejarah' => [
            'Sejarah', 'History', 'Ancient History',
        ],
        'filsafat' => [
            'Filsafat', 'Philosophy',
        ],
        'sosiologi' => [
            'Sosiologi', 'Sociology', 'Antropologi', 'Anthropology',
            'Social Sciences', 'Ilmu Sosial',
        ],
        'arkeologi' => [
            'Arkeologi', 'Archaeology',
        ],
        'keperawatan' => [
            'Keperawatan', 'Nursing', 'Midwifery', 'Kebidanan',
            'Fisioterapi', 'Physiotherapy', 'Terapi Okupasi', 'Occupational Therapy',
        ],
        'farmasi' => [
            'Farmasi', 'Pharmacy', 'Pharmaceutical Science', 'Pharmacology',
        ],
        'gizi' => [
            'Ilmu Gizi', 'Nutrition', 'Gizi', 'Exercise and Nutrition Sciences',
            'Ilmu Pangan dan Gizi', 'Food Science and Nutrition',
        ],
        'keuangan' => [
            'Keuangan', 'Finance', 'Keuangan / Perbankan', 'Perbankan',
            'Keuangan Syariah', 'FinTech', 'Manajemen Keuangan',
        ],
        'pariwisata' => [
            'Pariwisata', 'Tourism', 'Hospitality', 'Industri Perhotelan dan Pariwisata',
            'Manajemen Pariwisata', 'Tourism Management',
        ],
        'kedokteran_hewan' => [
            'Kedokteran Hewan', 'Veterinary', 'Peternakan', 'Livestock', 'Ilmu Peternakan',
        ],
        'perikanan' => [
            'Perikanan', 'Fishery', 'Fisheries', 'Akuakultur', 'Aquaculture',
        ],
        'kehutanan' => [
            'Kehutanan', 'Forestry',
        ],
        'kesehatan' => [
            'Kesehatan Masyarakat', 'Public Health', 'Global Health',
            'Ilmu Kesehatan', 'Health Sciences', 'Ilmu dan Teknologi Kesehatan',
            'Health Administration', 'Sistem Kesehatan Digital',
            'Pencitraan Biomedis dan Ilmu Radiologi',
        ],
        'komputer' => [
            'Ilmu Komputer', 'Computer Science', 'Keamanan Siber', 'Cybersecurity',
            'Ilmu Data', 'Data Science', 'Kecerdasan Buatan', 'Artificial Intelligence',
            'Sistem Informasi', 'Information Systems', 'Teknologi Informasi',
            'Information Technology', 'Software Engineering',
        ],
    ];

    /**
     * Get all DB aliases for a given major key.
     * Accepts either a canonical key (e.g., "informatika") or a user input
     * that matches one of the aliases.
     */
    public static function getAliases(string $input): array
    {
        $input = strtolower(trim($input));

        // Direct key match
        if (isset(self::$map[$input])) {
            return self::$map[$input];
        }

        // Search through aliases for a match
        foreach (self::$map as $key => $aliases) {
            foreach ($aliases as $alias) {
                if (strtolower($alias) === $input) {
                    return self::$map[$key];
                }
            }
        }

        // Partial match (e.g., "komputer" matches "Ilmu Komputer")
        foreach (self::$map as $key => $aliases) {
            foreach ($aliases as $alias) {
                if (str_contains(strtolower($alias), $input) || str_contains($input, strtolower($alias))) {
                    return self::$map[$key];
                }
            }
        }

        // No match found — return the input as-is for a direct DB search
        return [$input];
    }

    /**
     * Get the canonical (display) name for a major.
     */
    public static function getCanonicalName(string $input): string
    {
        $input = strtolower(trim($input));

        if (isset(self::$map[$input])) {
            return ucwords($input);
        }

        foreach (self::$map as $key => $aliases) {
            foreach ($aliases as $alias) {
                if (strtolower($alias) === $input) {
                    return ucwords($key);
                }
            }
        }

        return ucwords($input);
    }

    /**
     * Get all available canonical major names.
     */
    public static function getAllCanonical(): array
    {
        return array_keys(self::$map);
    }
}
