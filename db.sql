create database Gestion_exercices;
use Gestion_exercices;

create table exercice(
    id int primary key AUTO_INCREMENT,
    titre varchar(100),
    auteur varchar(255),
    date_creation date
);