<?php
date_default_timezone_set('Asia/Phnom_Penh');

function getKhmerDate() {
    // Append '@numbers=khmr' to force native Khmer digits (០-៩)
    $formatter = new IntlDateFormatter(
        'km_KH@numbers=khmr',
        IntlDateFormatter::FULL,
        IntlDateFormatter::MEDIUM,
        'Asia/Phnom_Penh',
        IntlDateFormatter::GREGORIAN
    );

    // Set custom date & time layout
    $formatter->setPattern("EEEE ទីd ខែMMMM ឆ្នាំy ម៉ោង hh:mm:ss a");

    return $formatter->format(new DateTime());
}

// Display result
echo getKhmerDate();
// Output: ថ្ងៃសុក្រ ទី២១ ខែសីហា ឆ្នាំ២០២៦ ម៉ោង ០៨:៣៨:៣៥ PM
?>