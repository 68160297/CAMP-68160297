<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop#HTML-FORM</title>

    {{-- ฟอนต์ Prompt จาก Google Fonts (รองรับภาษาไทย) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        /* จัดฟอร์มให้อยู่กลางจอ */
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 32px 16px;
            font-family: 'Prompt', sans-serif;
            color: #1f2937;
            background: linear-gradient(135deg, #6366f1, #a855f7, #ec4899);
        }

        form {
            width: 100%;
            max-width: 560px;
            padding: 32px 36px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
        }

        table { width: 100%; border-collapse: collapse; }

        h1 {
            margin: 0 0 16px;
            font-size: 1.6rem;
            font-weight: 600;
            text-align: center;
            color: #4f46e5;
        }

        td { padding: 8px 0; vertical-align: middle; }
        tbody td:first-child:not([colspan]) { width: 35%; padding-right: 12px; }

        input, textarea, select, button { font-family: inherit; font-size: 0.95rem; }

        input[type="text"],
        input[type="date"],
        input[type="number"],
        input[type="file"],
        textarea,
        select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            background: #f9fafb;
        }

        textarea { height: 110px; resize: vertical; }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
        }

        label { display: inline-block; margin-right: 16px; cursor: pointer; }
        input[type="radio"], input[type="checkbox"] { accent-color: #6366f1; }

        button {
            width: 100%;
            padding: 11px;
            margin-top: 8px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.15s, filter 0.15s;
        }

        button:hover { transform: translateY(-2px); filter: brightness(1.08); }
        button[type="reset"] { background: #e5e7eb; color: #374151; }
        button[type="submit"] { background: #4f46e5; color: #fff; }
    </style>
</head>
<body>
    <form action="#" method="get" enctype="multipart/form-data">
        <table>
            <thead>
                <tr>
                    <th colspan="2">
                        <h1>Workshop #HTML-FORM</h1>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>ชื่อ</td>
                    <td><input type="text" name="fname"></td>
                </tr>
                <tr>
                    <td>สกุล</td>
                    <td><input type="text" name="sname"></td>
                </tr>
                <tr>
                    <td>วัน/เดือน/ปีเกิด</td>
                    <td><input type="date" name="dob"></td>
                </tr>
                <tr>
                    <td>อายุ</td>
                    <td><input type="number" name="age" min="0"></td>
                </tr>
                <tr>
                    <td>เพศ</td>
                    <td>
                        <label><input type="radio" name="gender" value="male"> ชาย</label>
                        <label><input type="radio" name="gender" value="female"> หญิง</label>
                    </td>
                </tr>
                <tr>
                    <td>รูป</td>
                    <td><input type="file" name="picture" accept="image/*"></td>
                </tr>
                <tr>
                    <td>ที่อยู่</td>
                    <td><textarea name="address" rows="10" cols="30"></textarea></td>
                </tr>
                <tr>
                    <td>สีที่ชอบ</td>
                    <td>
                        <select name="color">
                            <option value="red" selected>สีแดง</option>
                            <option value="green">สีเขียว</option>
                            <option value="blue">สีน้ำเงิน</option>
                            <option value="yellow">สีเหลือง</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>แนวเพลงที่ชอบ</td>
                    <td>
                        <label><input type="radio" name="music" value="phuea-chiwit"> เพื่อชีวิต</label>
                        <label><input type="radio" name="music" value="luk-thung"> ลูกทุ่ง</label>
                        <label><input type="radio" name="music" value="other"> อื่นๆ</label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <label><input type="checkbox" name="consent" value="1"> ยินยอมให้เก็บข้อมูล</label>
                    </td>
                </tr>
                <tr>
                    <td><button type="reset">Reset</button></td>
                    <td><button type="submit">Submit</button></td>
                </tr>
            </tbody>
        </table>
    </form>
</body>
</html>
