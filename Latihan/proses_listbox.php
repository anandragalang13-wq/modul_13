<?php
if (isset($_POST['Pilih'])) {
    $hobby = $_POST['hobby'];
    echo "Hobby yang Anda pilih: <br>";
    foreach ($hobby as $nilai) {
        echo "- $nilai <br>";
    }
}
?>