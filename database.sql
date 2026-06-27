USE db_kepegawaian;

CREATE TABLE pegawai(
id INT AUTO_INCREMENT PRIMARY KEY,
nama VARCHAR(100),
jabatan VARCHAR(100)
);

INSERT INTO pegawai (nama, jabatan)
VALUES
('Mega','Guru'),
('Doni','Staff'),
('Budi','admin');
