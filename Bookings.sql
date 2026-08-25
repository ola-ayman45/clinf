CREATE TABLE Bookings (
    booking_id INT PRIMARY KEY AUTO_INCREMENT,
    
    -- ربط المريض الذي قام بالحجز
    patient_id INT NOT NULL,
    
    -- ربط العيادة التي تم اختيارها
    clinic_id INT NOT NULL,
    
    -- ربط الطبيب المسؤول عن الموعد
    doctor_id INT NOT NULL,
    
    -- تفاصيل الموعد
    booking_date DATE NOT NULL,
    booking_time TIME NOT NULL,
    
    -- حالة الموعد (مهم جداً للمدير والأطباء)
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    
    -- التاريخ الذي تم فيه الحجز
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    -- علاقات الربط (Foreign Keys)
    FOREIGN KEY (patient_id) REFERENCES Patients(id),
    FOREIGN KEY (clinic_id) REFERENCES Clinics(id),
    FOREIGN KEY (doctor_id) REFERENCES Users(user_id)
);