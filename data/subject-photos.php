<?php
/**
 * Background photos for the crash course curriculum rows (Step 1, 2 and 3,
 * live and recorded pages).
 *
 * Each row passes its subject names (or its title) to uw_subject_photo_img(),
 * which returns the <img> for the first name that matches a keyword below, or
 * the fallback photo when none do. Rows are matched by subject, not by day,
 * because the live pages get their day-by-day subjects from Mastery and the
 * order changes with every cohort.
 *
 * To add a photo: put it in /assets/Photos/Subjects/ and add a keyword line.
 * Keywords are matched case-insensitively anywhere in the name, so 'gastro'
 * covers both "Gastrointestinal" and "Gastroenterology". The optional second
 * value is the CSS object-position, for photos whose subject is off-centre.
 *
 * Styles: .crs-bg in /styles/crash-course-brochure.css.
 */

const UW_SUBJECT_PHOTOS = [
    'cardio'     => ['/assets/Photos/Subjects/cardiovascular.webp', 'center 45%'],
    'gastro'     => ['/assets/Photos/Subjects/gastro.webp', 'center 50%'],
    'hepat'      => ['/assets/Photos/Subjects/gastro.webp', 'center 50%'],
    'genetic'    => ['/assets/Photos/Subjects/genetics.webp', 'center'],
    'microbio'   => ['/assets/Photos/Subjects/microbiology.webp', 'center 55%'],
    'bacterio'   => ['/assets/Photos/Subjects/microbiology.webp', 'center 55%'],
    'virolog'    => ['/assets/Photos/Subjects/microbiology.webp', 'center 55%'],
    'musculo'    => ['/assets/Photos/Subjects/musculoskeletal.webp', 'center 30%'],
    'neuro'      => ['/assets/Photos/Subjects/neurology.webp', 'center 40%'],
    'patholog'   => ['/assets/Photos/Subjects/pathology.webp', 'center 60%'],
    'hematolog'  => ['/assets/Photos/Subjects/hematology.webp', 'center'],
    'psychiat'   => ['/assets/Photos/Subjects/psychiatry.webp', 'center 35%'],
    'renal'      => ['/assets/Photos/Subjects/renal.webp', 'center 45%'],
    'pediatric'  => ['/assets/Photos/pediatrics-child-exam.webp', 'center 30%'],
    'surgery'    => ['/assets/Photos/general-surgery-operating-room.webp', 'center 40%'],
    'ethic'      => ['/assets/Photos/family-medicine-consultation.webp', 'center 35%'],
    'ccs'        => ['/assets/Photos/internal-medicine-rounds.webp', 'center 45%'],
    'biostat'    => ['/assets/Photos/new-jersey-physician-chart.webp', 'center 55%'],
];

const UW_SUBJECT_PHOTO_FALLBACK = ['/assets/Photos/doctor-writing-with-stethoscope.webp', 'center 60%'];

/** The decorative background <img> for a curriculum row, from its subject names. */
function uw_subject_photo_img(array $names): string
{
    $photo = UW_SUBJECT_PHOTO_FALLBACK;
    foreach ($names as $name) {
        foreach (UW_SUBJECT_PHOTOS as $keyword => $match) {
            if (stripos((string) $name, $keyword) !== false) {
                $photo = $match;
                break 2;
            }
        }
    }
    [$src, $pos] = $photo;
    return '<img class="crs-bg" src="' . htmlspecialchars($src, ENT_QUOTES, 'UTF-8') . '" alt="" loading="lazy" decoding="async"'
        . ' style="object-position:' . htmlspecialchars($pos, ENT_QUOTES, 'UTF-8') . '" />';
}
