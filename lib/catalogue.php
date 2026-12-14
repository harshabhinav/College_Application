<?php
declare(strict_types=1);

/**
 * The single source of truth for degrees, branches, quotas, exams
 * and sample colleges. Both the server (validation) and the client
 * (cascading dropdowns + college picker) read from here.
 *
 * All colleges are fictional sample data for an academic demo.
 */

function catalogue_degrees(): array
{
    return [
        'BE' => [
            'name'           => 'B.E.',
            'full'           => 'Bachelor of Engineering',
            'level'          => 'UG',
            'branches'       => ['CSE', 'ISE', 'AI & ML', 'ECE', 'EEE', 'Mechanical', 'Civil'],
            'quotas'         => ['Government (KCET)', 'Management', 'COMEDK'],
            'exams'          => ['KCET', 'COMEDK', 'None'],
            'academic_block' => 'pcm',          // Class XII PCM required
            'needs_grad'     => false,
        ],
        'BSC' => [
            'name'           => 'B.Sc.',
            'full'           => 'Bachelor of Science',
            'level'          => 'UG',
            'branches'       => ['Computer Science', 'Physics', 'Chemistry', 'Mathematics', 'Electronics'],
            'quotas'         => ['Merit (direct)', 'Management'],
            'exams'          => ['None'],
            'academic_block' => 'stream',
            'needs_grad'     => false,
        ],
        'BCOM' => [
            'name'           => 'B.Com.',
            'full'           => 'Bachelor of Commerce',
            'level'          => 'UG',
            'branches'       => ['General', 'Accounting & Finance', 'Business Analytics'],
            'quotas'         => ['Merit (direct)', 'Management'],
            'exams'          => ['None'],
            'academic_block' => 'stream',
            'needs_grad'     => false,
        ],
        'BBA' => [
            'name'           => 'BBA',
            'full'           => 'Bachelor of Business Administration',
            'level'          => 'UG',
            'branches'       => ['General', 'Finance', 'Marketing'],
            'quotas'         => ['Merit (direct)', 'Management'],
            'exams'          => ['None'],
            'academic_block' => 'stream',
            'needs_grad'     => false,
        ],
        'BCA' => [
            'name'           => 'BCA',
            'full'           => 'Bachelor of Computer Applications',
            'level'          => 'UG',
            'branches'       => ['Computer Applications'],
            'quotas'         => ['Merit (direct)', 'Management'],
            'exams'          => ['None'],
            'academic_block' => 'stream',
            'needs_grad'     => false,
        ],
        'MTECH' => [
            'name'           => 'M.Tech',
            'full'           => 'Master of Technology',
            'level'          => 'PG',
            'branches'       => ['CSE', 'VLSI Design'],
            'quotas'         => ['Government (PGCET/GATE)', 'Management'],
            'exams'          => ['PGCET', 'GATE'],
            'academic_block' => 'pcm',
            'needs_grad'     => true,
        ],
        'MBA' => [
            'name'           => 'MBA',
            'full'           => 'Master of Business Administration',
            'level'          => 'PG',
            'branches'       => ['Finance', 'Marketing', 'HR', 'Business Analytics'],
            'quotas'         => ['Government (PGCET)', 'Management'],
            'exams'          => ['PGCET', 'CAT', 'MAT', 'KMAT'],
            'academic_block' => 'stream',
            'needs_grad'     => true,
        ],
        'MCA' => [
            'name'           => 'MCA',
            'full'           => 'Master of Computer Applications',
            'level'          => 'PG',
            'branches'       => ['Computer Applications'],
            'quotas'         => ['Government (PGCET)', 'Management'],
            'exams'          => ['PGCET'],
            'academic_block' => 'stream',
            'needs_grad'     => true,
        ],
    ];
}

/**
 * Sample colleges. offers[DEGREE_KEY] = [list of branches offered].
 * fee is a two-value tuple [min, max] in Lakhs per year (illustrative).
 */
function catalogue_colleges(): array
{
    return [
        [
            'id'   => 'meridian',
            'name' => 'Meridian Institute of Technology',
            'city' => 'Bengaluru',
            'type' => 'Private, autonomous',
            'fee'  => [1.4, 2.2],
            'offers' => [
                'BE'    => ['CSE', 'ISE', 'AI & ML', 'ECE', 'EEE', 'Mechanical'],
                'MTECH' => ['CSE', 'VLSI Design'],
                'MBA'   => ['Finance', 'Marketing'],
            ],
        ],
        [
            'id'   => 'cauvery',
            'name' => 'Cauvery College of Engineering',
            'city' => 'Mysuru',
            'type' => 'Private, affiliated',
            'fee'  => [1.1, 1.6],
            'offers' => [
                'BE'  => ['CSE', 'ISE', 'ECE', 'Mechanical', 'Civil'],
                'MCA' => ['Computer Applications'],
            ],
        ],
        [
            'id'   => 'nandi',
            'name' => 'Nandi Institute of Management',
            'city' => 'Bengaluru',
            'type' => 'Private',
            'fee'  => [1.2, 1.9],
            'offers' => [
                'BBA'  => ['General', 'Finance'],
                'BCOM' => ['General', 'Accounting & Finance'],
                'MBA'  => ['Finance', 'Marketing', 'HR', 'Business Analytics'],
            ],
        ],
        [
            'id'   => 'sahyadri',
            'name' => 'Sahyadri Science & Arts College',
            'city' => 'Mangaluru',
            'type' => 'Government aided',
            'fee'  => [0.2, 0.5],
            'offers' => [
                'BSC'  => ['Computer Science', 'Physics', 'Chemistry', 'Mathematics'],
                'BCOM' => ['General'],
                'BCA'  => ['Computer Applications'],
            ],
        ],
        [
            'id'   => 'kaveri',
            'name' => 'Kaveri Technical Campus',
            'city' => 'Hubballi',
            'type' => 'Private',
            'fee'  => [1.0, 1.5],
            'offers' => [
                'BE'  => ['CSE', 'AI & ML', 'ECE', 'Civil', 'Mechanical'],
                'BCA' => ['Computer Applications'],
                'MCA' => ['Computer Applications'],
            ],
        ],
        [
            'id'   => 'lakshya',
            'name' => 'Lakshya College of Commerce',
            'city' => 'Mysuru',
            'type' => 'Private',
            'fee'  => [0.6, 1.0],
            'offers' => [
                'BCOM' => ['General', 'Accounting & Finance', 'Business Analytics'],
                'BBA'  => ['General', 'Marketing'],
            ],
        ],
        [
            'id'   => 'aravalli',
            'name' => 'Aravalli Institute of Computing',
            'city' => 'Bengaluru',
            'type' => 'Private, autonomous',
            'fee'  => [1.1, 1.8],
            'offers' => [
                'BCA'   => ['Computer Applications'],
                'BSC'   => ['Computer Science', 'Electronics'],
                'MCA'   => ['Computer Applications'],
                'MTECH' => ['CSE'],
            ],
        ],
        [
            'id'   => 'tungabhadra',
            'name' => 'Tungabhadra Government Engineering College',
            'city' => 'Ballari',
            'type' => 'Government',
            'fee'  => [0.3, 0.6],
            'offers' => [
                'BE' => ['CSE', 'ISE', 'ECE', 'EEE', 'Mechanical', 'Civil'],
            ],
        ],
    ];
}

/** Quick lookup helpers. */
function cat_degree(string $key): ?array
{
    $d = catalogue_degrees();
    return $d[$key] ?? null;
}

function cat_college(string $id): ?array
{
    foreach (catalogue_colleges() as $c) {
        if ($c['id'] === $id) { return $c; }
    }
    return null;
}

/** Colleges offering a degree, optionally filtered to those offering at least one of $branches. */
function cat_colleges_for(string $degreeKey, array $branches = []): array
{
    $out = [];
    foreach (catalogue_colleges() as $c) {
        if (!isset($c['offers'][$degreeKey])) { continue; }
        if (!empty($branches)) {
            $inter = array_intersect($c['offers'][$degreeKey], $branches);
            if (empty($inter)) { continue; }
        }
        $out[] = $c;
    }
    return $out;
}

/** JSON view of the catalogue for the browser-side filtering. */
function catalogue_as_json(): string
{
    return json_encode([
        'degrees'  => catalogue_degrees(),
        'colleges' => catalogue_colleges(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
