CREATE TABLE Doctors (
    doctor_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE,           -- للربط مع جدول Users (اسم المستخدم وكلمة المرور)
    full_name VARCHAR(100),       -- الاسم
    phone_number VARCHAR(20),     -- رقم الجوال
    age INT,                      -- العمر
    clinic_id INT,                -- للربط بالعيادة
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (clinic_id) REFERENCES Clinics(clinic_id)
);