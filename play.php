<?php

function calculateGrade($list): void
{
    $listCount = count($list);
    $final_list = [];
    for ($i = 0; $i < $listCount; $i++) {
        $max_green = null;
        //        printf("%s\n max-green", $max_green);
        for ($k = 0; $k < $listCount; $k++) {
            if ($i !== $k && ($max_green === null || $list[$k] > $max_green)) {
                $max_green = $list[$k];
            }
        }
        $final_list[] = $max_green;
    }
    foreach ($final_list as $k => $v) {
        printf("%s\n", $v);
    }
}

$inputline = fgets(STDIN);
$array = array_map('intval', explode(' ', rtrim($inputline)));
calculateGrade($array);
