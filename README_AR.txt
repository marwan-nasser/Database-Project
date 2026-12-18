طريقة التشغيل (ببساطة):

1- فك ضغط الملف وضع مجلد car_rental_part2_simple داخل:
   C:\xampp\htdocs

2- افتح XAMPP وشغّل Apache و MySQL.

3- افتح phpMyAdmin من المتصفح:
   http://localhost/phpmyadmin

4- اضغط Import ثم اختر الملف:
   sql/database.sql
   ثم اضغط Go.

5- افتح الموقع:
   http://localhost/car_rental_part2_simple/

الصفحات:
- Offices: إضافة وعرض الفروع.
- Cars: إضافة السيارات وعرضها وتغيير حالتها.
- Cars Status Report: اختيار يوم وعرض حالة السيارات في هذا اليوم.

ملاحظة:
جدول car_status_history يحفظ كل تغيير في حالة السيارة، لكي يعرض التقرير الحالة الصحيحة في اليوم الذي تختاره.
بيانات الاتصال الافتراضية في config.php مناسبة لإعداد XAMPP المعتاد (root بدون كلمة مرور).
