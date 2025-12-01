CREATE DATABASE dblume;

USE dblume;

CREATE TABLE tbcadastro(
codi_t int primary key auto_increment,
nome_t varchar(40) not null,
emai_t varchar(40) not null,
senh_t varchar(8) not null,
sexo_t varchar(1) not null,
dtna_t date
);

SELECT * FROM tbcadastro;