<?php
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة أكاديمية رياضية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="flex justify-end mb-4">
            <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
        </div>
        <h1 class="text-3xl text-emerald-600 mb-4">مرحباً!</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-emerald-600 text-lg mb-2">دورات</h2>
                <p id="courses-count" class="text-lg"></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-emerald-600 text-lg mb-2">تدريبات</h2>
                <p id="trainings-count" class="text-lg"></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-emerald-600 text-lg mb-2">تقييم</h2>
                <p id="evaluations-count" class="text-lg"></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-emerald-600 text-lg mb-2">طلاب</h2>
                <p id="students-count" class="text-lg"></p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mt-4">
            <a href="courses.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">إدارة الدورات</a>
            <a href="trainings.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">إدارة التدريبات</a>
            <a href="evaluations.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">إدارة التقييم</a>
            <a href="students.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">إدارة الطلاب</a>
            <a href="teachers.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">إدارة المدرسين</a>
        </div>
    </div>

    <script>
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('courses-count').innerText = data.courses;
                document.getElementById('trainings-count').innerText = data.trainings;
                document.getElementById('evaluations-count').innerText = data.evaluations;
                document.getElementById('students-count').innerText = data.students;
            });
    </script>

    <style>
        .glassmorphism {
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
    </style>
</body>
</html>