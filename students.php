<?php
$student= [
    "student1" => [
        "name" => "jalal",
        "grade" => 87,
        "age" => 30
    ],
    "student2" => [
        "name" => "ansam",
        "grade" => 97,
        "age" => 21
    ],
    "student3" => [
        "name" => "yaser",
        "grade" => 75,
        "age" => 18
    ],
    "student4" => [
        "name" => "samia",
        "grade" => 88,
        "age" => 20
    ],
    "student5" => [
        "name" => "nour",
        "grade" => 95,
        "age" => 22
    ]
];

function calculateStatus($grade) {
    if ($grade >= 90) {
        return "ممتاز";
    } elseif ($grade >= 80) {
        return "جيد جدا";
    } elseif ($grade >= 70) {
        return "جيد";
    } elseif ($grade >= 60) {
        return "مقبول";
    } else {
        return "راسب";
    }
};
// حساب الإحصائيات
$max = 0;
$min = 100;
$sum = 0;
$passed = 0;

foreach ($student as $s) {
    $grade = $s["grade"];

    if ($grade > $max) $max = $grade;
    if ($grade < $min) $min = $grade;

    $sum += $grade;

    if ($grade >= 60) $passed++;
}

$average = $sum / count($student);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>بيانات الطلاب</title>
    <style>
        table {
            border-collapse: collapse;
            width: 60%;
            margin: 20px auto;
            text-align: center;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">جدول بيانات الطلاب</h2>

<table>
    <tr>
        <th>الاسم</th>
        <th>الدرجة</th>
        <th>العمر</th>
        <th>الحالة</th>
    </tr>

    <?php foreach ($student as $student): ?>
    <tr>
        <td><?php echo $student["name"]; ?></td>
        <td><?php echo $student["grade"]; ?></td>
        <td><?php echo $student["age"]; ?></td>
        <td><?php echo calculateStatus($student["grade"]); ?></td>
    </tr>
    <?php endforeach; ?>

</table>
<div>
    <h3>الإحصائيات:</h3>
    <p>أعلى درجة: <?php echo $max; ?></p>
    <p>أقل درجة: <?php echo $min; ?></p>
    <p>معدل الدرجات: <?php echo round($average, 2); ?></p>
    <p>عدد الطلاب الناجحين: <?php echo $passed; ?></p>
</div>

</body>
</html>