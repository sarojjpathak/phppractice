<?php
$file = "notes.pdf";


header("Content-Type: application/pdf");

header("Content-Disposition: attachment; filename=notes.pdf");

readfile($file);

?>