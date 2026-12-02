<?php

return [
    // Demo mode: sample jobs show on any server (e.g. Render free), not only on local.
    // Turn on with SHOW_SAMPLE_DATA=true in .env / Render Environment. Remove it when real data is connected.
    'show_sample' => (bool) env('SHOW_SAMPLE_DATA', false),
];
