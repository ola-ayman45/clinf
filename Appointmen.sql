CREATE TABLE Appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(100) NOT NULL,
    doctor_id INT NOT NULL,
    clinic_id INT NOT NULL,
    appointment_date DATETIME NOT NULL,
    
    -- الربط الصحيح بناءً على اسم العمود في جدولك (user_id)
    FOREIGN KEY (doctor_id) REFERENCES Users(user_id)
);