CREATE TABLE Users (
    -- المعرف الفريد لكل مستخدم (Primary Key)
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    
    -- اسم المستخدم للدخول (يجب أن يكون فريداً لمنع التكرار)
    username VARCHAR(50) NOT NULL UNIQUE,
    
    -- كلمة المرور (يجب أن تُخزن مشفرة في الكود البرمجي لاحقاً)
    password VARCHAR(255) NOT NULL,
    
    -- الصلاحيات (Role): نستخدم الأرقام لزيادة الكفاءة والسرعة
    -- 0: موظف استقبال | 1: طبيب | 2: مدير (Admin)
    role_id TINYINT NOT NULL,
    
    -- الاسم الكامل للموظف ليظهر في واجهة الموقع
    full_name VARCHAR(100),
    
    -- تاريخ إنشاء الحساب (مفيد جداً في التقارير والتدقيق)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);