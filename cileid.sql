ALTER TABLE Users 
ADD COLUMN clinic_id INT,
ADD CONSTRAINT fk_doctor_clinic 
FOREIGN KEY (clinic_id) REFERENCES Clinics(clinic_id);