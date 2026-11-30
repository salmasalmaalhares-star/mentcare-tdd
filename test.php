<?php
require 'validator.php';

echo (isValidEmail("patient@mentcare.ly") === true) ? "اختبار 1: نجح<br>" : "اختبار 1: فشل (Red)<br>";
echo (isValidEmail("patient.mentcare.ly") === false) ? "اختبار 2: نجح<br>" : "اختبار 2: فشل (Red)<br>";
?>