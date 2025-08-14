<?php
$schedule = [
    "Buổi 1" => [
        ["Bài tập 1", "https://laptrinhweb.fwh.is/Buoi%201/Bai1.php", "Hello, World!"],
        ["Bài tập 2", "https://laptrinhweb.fwh.is/Buoi%201/Bai2.php", "Viết Bảng"],
        ["Bài tập 3", "https://laptrinhweb.fwh.is/Buoi%201/Bai3.php", "các hàm xử lý các phép tính:"],
        ["Bài tập 4", "https://laptrinhweb.fwh.is/Buoi%201/Bai4.php", "hàm xử lý với mảng"],
    ],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ bài tập</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(120deg, #f0f8ff, #dcecfb);
            scroll-behavior: smooth;
        }
        header {
            background: linear-gradient(90deg, #007BFF, #00C6FF);
            color: white;
            padding: 20px;
            text-align: center;
            box-shadow: 0 3px 8px rgba(0,0,0,0.2);
        }
        nav {
            background: white;
            padding: 12px 0;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        nav a {
            text-decoration: none;
            margin: 0 15px;
            color: #007BFF;
            font-weight: bold;
            padding: 8px 12px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        nav a:hover {
            background: #007BFF;
            color: white;
        }
        main {
            max-width: 1000px;
            margin: auto;
            padding: 20px;
        }
        section {
            background: white;
            margin: 20px 0;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            animation: fadeIn 0.8s ease;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(10px);}
            to {opacity: 1; transform: translateY(0);}
        }
        h2 {
            border-bottom: 3px solid #007BFF;
            padding-bottom: 5px;
            color: #007BFF;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        h2::before {
            content: "📅";
            font-size: 28px;
        }
        ul {
            list-style: none;
            padding: 0;
            margin-top: 15px;
        }
        ul li {
            margin: 12px 0;
            background: #f9f9f9;
            padding: 12px;
            border-radius: 8px;
            transition: all 0.3s ease;
            border-left: 5px solid #007BFF;
        }
        ul li:hover {
            background: #eef5ff;
            transform: translateX(4px);
        }
        ul li a {
            color: #333;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            display: block;
        }
        ul li a:hover {
            color: #007BFF;
        }
        .desc {
            font-size: 14px;
            color: #666;
            margin-top: 4px;
        }
    </style>
</head>
<body>

<header>
    <h1>📘 Trang chủ bài tập</h1>
    <p>Chọn buổi học để xem danh sách bài tập</p>
</header>

<nav>
    <?php foreach ($schedule as $buoi => $bai_tap): ?>
        <a href="#<?php echo urlencode($buoi); ?>"><?php echo $buoi; ?></a>
    <?php endforeach; ?>
</nav>

<main>
    <?php foreach ($schedule as $buoi => $bai_tap): ?>
        <section id="<?php echo urlencode($buoi); ?>">
            <h2><?php echo $buoi; ?></h2>
            <ul>
                <?php foreach ($bai_tap as $bt): ?>
                    <li>
                        <a href="<?php echo $bt[1]; ?>">📄 <?php echo $bt[0]; ?></a>
                        <div class="desc"><?php echo $bt[2]; ?></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endforeach; ?>
</main>

</body>
</html>
