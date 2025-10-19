create database if not exists biblioteca;

use biblioteca;

create table lector(
	id_lector int not null primary key auto_increment,
    nombre varchar(100) not null,
    apellido varchar(100) not null,
    correo varchar(255) not null,
    dni varchar(8) not null,
    telefono varchar(20) not null
);

select * from lector;

truncate table lector;

create table prestamo(
	id_prestamo int not null primary key auto_increment,
    lector_id int not null,
    fecha_inicio date not null,
    fecha_entrega date not null,
    nombre_libro text not null,
    estado enum('prestado', 'devuelto', 'en biblioteca') not null,
    imagen varchar(255) not null,
    FOREIGN KEY (lector_id) REFERENCES lector(id_lector)
);

select * from prestamo;
