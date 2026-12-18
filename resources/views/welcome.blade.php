<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop#HTML-FORM</title>
    {{-- ถ้ามีไฟล์ CSS ของตัวเอง ให้วางไว้ที่ public/css/style.css แล้วเอาคอมเมนต์ออก --}}
    {{-- <link rel="stylesheet" href="{{ asset('css/style.css') }}"> --}}
</head>
<body>
    <form action="#" method="get" enctype="multipart/form-data">
        <table>
            <thead>
                <tr>
                    <th colspan="2" align="left">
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
