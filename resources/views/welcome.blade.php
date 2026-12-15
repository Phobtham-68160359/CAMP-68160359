
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Workshop HTML Form</title>
    <link rel="stylesheet" href="css/mycss.css"/>
</head>
<body>

    <h1>Workshop #HTML - FORM</h1>

    <form>

        <table>
            <tr>
                <td>ชื่อ</td>
                <td><input type="text" name="fname"></td>
            </tr>

            <tr>
                <td>สกุล</td>
                <td><input type="text" name="lname"></td>
            </tr>

            <tr>
                <td>วัน/เดือน/ปีเกิด</td>
                <td><input type="date" name="birthday"></td>
            </tr>

            <tr>
                <td>อายุ</td>
                <td><input type="number" name="age"></td>
            </tr>

            <tr>
                <td>เพศ</td>
                <td>
                    <input type="radio" name="gender" value="ชาย">ชาย
                    <input type="radio" name="gender" value="หญิง">หญิง
                </td>
            </tr>

            <tr>
                <td>รูป</td>
                <td><input type="file" name="picture"></td>
            </tr>

            <tr>
                <td>ที่อยู่</td>
                <td>
                    <textarea name="address" rows="5" cols="20"></textarea>
                </td>
            </tr>

            <tr>
                <td>สีที่ชอบ</td>
                <td>
                    <select name="color">
                        <option value="red">สีแดง</option>
                        <option value="blue">สีน้ำเงิน</option>
                        <option value="green">สีเขียว</option>
                        <option value="yellow">สีเหลือง</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>แนวเพลงที่ชอบ</td>
                <td>
                    <input type="radio" name="music" value="เพื่อชีวิต">เพื่อชีวิต
                    <input type="radio" name="music" value="ลูกทุ่ง">ลูกทุ่ง
                    <input type="radio" name="music" value="อื่นๆ">อื่นๆ
                </td>
            </tr>
        </table>

        <br>

        <input type="checkbox" name="agree" value="yes">
        ยินยอมให้เก็บข้อมูล

        <br><br><br>

        <input type="reset" value="Reset">

        <input type="submit" value="Submit" style="margin-left: 140px;">

    </form>

</body>
</html>
