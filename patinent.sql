CREATE TABLE Patients (
    -- رقم الهوية: هو المفتاح الأساسي (Primary Key) لأنه لا يتكرر أبداً للمريض
    id_number VARCHAR(20) PRIMARY KEY, 
    
    -- اسم المستخدم: نستخدمه للدخول للنظام بدلاً من البريد الإلكتروني
    username VARCHAR(50) UNIQUE NOT NULL, 
    
    -- الاسم الكامل للمريض: لتخزين اسمه الحقيقي
    full_name VARCHAR(100) NOT NULL,
    
    -- العمر: رقم صحيح، قد نحتاجه في السجلات الطبية
    age INT, 
    
    -- كلمة المرور المشفرة: نستخدم Hash لضمان عدم معرفة كلمة السر حتى لو تم سرقة البيانات
    password_hash VARCHAR(255) NOT NULL, 
    
    -- رقم الهاتف: وسيلة اتصال للتذكير بالمواعيد
    phone VARCHAR(20)
);