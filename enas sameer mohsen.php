
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بيانات الطلاب</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap');
        body { font-family: 'Cairo', sans-serif; background: linear-gradient(to right, #4facfe 0%, #00f2fe 100%); display: flex; justify-content: center; align-items: center; flex-direction: column; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; }
        .container { background-color: #ffffff; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15); width: 95%; max-width: 1000px; }
        h2, h3 { color: #333; text-align: center; margin-bottom: 25px; font-weight: 700; position: relative; }
        h2::after { content: ''; display: block; width: 60px; height: 4px; background: #00f2fe; margin: 10px auto 0; border-radius: 2px; }
        
        /* Search Input Styling */
        .search-container {
            margin-bottom: 20px;
            position: relative;
        }
        .search-container input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 25px;
            outline: none;
            transition: border-color 0.3s;
        }
        .search-container input:focus {
            border-color: #4facfe;
        }
        .search-container .fa-search {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
        }

        table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 30px; overflow: hidden; border-radius: 10px; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08); }
        th, td { padding: 15px; text-align: right; border-bottom: 1px solid #eee; transition: background-color 0.3s ease; }
        th { background-color: #4facfe; color: #ffffff; font-weight: 700; letter-spacing: 0.5px; cursor: pointer; }
        th i { margin-right: 5px; }
        th:first-child { border-top-right-radius: 10px; }
        th:last-child { border-top-left-radius: 10px; }
        tbody tr:nth-child(even) { background-color: #f8fcfd; }
        tbody tr:hover { background-color: #e6f7ff; }
        tbody tr:last-child td { border-bottom: none; }
        td { color: #555; font-weight: 400; }
        .summary { text-align: center; margin-top: 20px; padding: 15px; background: #e0f7fa; border-radius: 8px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08); display: inline-block; color: #00796b; font-size: 1.2em; }
    </style>
</head>
<body>

<?php
// بيانات الطلاب
$students = [
    ['stdNo' => '20003', 'stdName' => 'Ahmed Ali', 'stdEmail' => 'ahmed@gmail.com', 'stdGAP' => 88.7],
    ['stdNo' => '30304', 'stdName' => 'Mona Khalid', 'stdEmail' => 'mona@gmail.com', 'stdGAP' => 78.5],
    ['stdNo' => '10002', 'stdName' => 'Bilal Hmaza', 'stdEmail' => 'bilal@gmail.com', 'stdGAP' => 98.7],
    ['stdNo' => '10005', 'stdName' => 'Said Ali', 'stdEmail' => 'said@gmail.com', 'stdGAP' => 98.7],
    ['stdNo' => '10007', 'stdName' => 'Mohammed ahmed', 'stdEmail' => 'mohamed@gmail.com', 'stdGAP' => 98.7]
];

$totalStudents = count($students);
?>

<div class="container">
    <h2>بيانات الطلاب</h2>
    
    <div class="search-container">
        <input type="text" id="searchInput" placeholder="ابحث عن طالب...">
        <i class="fas fa-search"></i>
    </div>

    <table id="studentsTable">
        <thead>
            <tr>
                <th>الرقم</th>
                <th>الاسم</th>
                <th>البريد الإلكتروني</th>
                <th>المعدل</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $student): ?>
            <tr>
                <td><?= htmlspecialchars($student['stdNo']) ?></td>
                <td><?= htmlspecialchars($student['stdName']) ?></td>
                <td><?= htmlspecialchars($student['stdEmail']) ?></td>
                <td><?= htmlspecialchars($student['stdGAP']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <h3 class="summary">عدد الطلاب الإجمالي: <?= $totalStudents ?></h3>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let searchValue = this.value.toLowerCase();
        let tableRows = document.querySelectorAll('#studentsTable tbody tr');

        tableRows.forEach(row => {
            let rowText = row.textContent.toLowerCase();
            if (rowText.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
</body>
</html>



