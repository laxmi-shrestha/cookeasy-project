<?php
session_start();

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@gmail.com', 'echo password_hash("admin123", PASSWORD_DEFAULT);', 'admin');

INSERT INTO users (username, email, password, role)
VALUES ('laxmi', 'laxmi01001100@gmail.com', 'echo password_hash("laxmi", PASSWORD_DEFAULT);', 'user');


?>