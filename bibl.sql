CREATE DATABASE blibioteka1;

USE blibioteka1;

CREATE TABLE Autor (
    id INT PRIMARY KEY,
    imie VARCHAR(50) NOT NULL,
    nazwisko VARCHAR(50) NOT NULL
);

CREATE TABLE Czytelnicy (
    id INT PRIMARY KEY,
    imie VARCHAR(50) NOT NULL,
    nazwisko VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL,
    telefon INT(9) NOT NULL
);

CREATE TABLE Gatunek (
    id INT PRIMARY KEY,
    nazwa VARCHAR(50) NOT NULL
);

CREATE TABLE Ksiazki (
    id INT PRIMARY KEY,
    tytul VARCHAR(50) NOT NULL,
    id_wydawnictwo INT NOT NULL,
    id_gatunek INT NOT NULL,
    rok_wydania YEAR NOT NULL
);

CREATE TABLE Wydawnictwo (
    id INT PRIMARY KEY,
    nazwa VARCHAR(50) NOT NULL,
    miasto VARCHAR(50) NOT NULL
);

CREATE TABLE Wypozyczalnia (
    id INT PRIMARY KEY,
    id_czytelnicy INT NOT NULL,
    id_ksiazki INT NOT NULL,
    data_wypozyczenia DATE NOT NULL,
    data_zwrotu DATE NOT NULL
);

COMMIT;