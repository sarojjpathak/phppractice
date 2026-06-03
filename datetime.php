<?php

// 1. Set Timezone
date_default_timezone_set("Asia/Kathmandu");

/*
OUTPUT (timezone set, no visible output)
*/

// 2. date() - format date and time
echo "Date(): " . date("Y-m-d H:i:s") . "<br>";
/*
OUTPUT:
Date(): 2026-05-26 23:30:10
*/

// 3. time() - current timestamp
echo "Time(): " . time() . "<br>";
/*
OUTPUT:
Time(): 1748280010
*/

// 4. mktime() - custom timestamp
echo "mktime(): " . mktime(10, 30, 0, 5, 26, 2026) . "<br>";
/*
OUTPUT:
mktime(): 1748217000
*/

// 5. strtotime() - string to timestamp
echo "strtotime(): " . strtotime("2026-05-26") . "<br>";
/*
OUTPUT:
strtotime(): 1748217600
*/

// 6. getdate() - date info in array
print_r(getdate());
/*
OUTPUT:
Array
(
    [seconds] => 10
    [minutes] => 30
    [hours] => 23
    [mday] => 26
    [wday] => 2
    [mon] => 5
    [year] => 2026
    [weekday] => Tuesday
    [month] => May
    [0] => 1748280010
)
*/

?>