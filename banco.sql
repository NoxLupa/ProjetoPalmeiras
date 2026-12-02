create database projetoPalmeiras;

use projetoPalmeiras;

create table cliente(
CPF int not null primary key auto_increment,
nome varchar(100) not null,
telefone varchar(20) not null,
endereco varchar(200) not null
)engine = InnoDB;

create table compra(
codigoCompra int not null primary key auto_increment,
dataCompra datetime not null,
precoTotal decimal(10,2),
clienteCPF int not null
)engine = InnoDB;

alter table compra modify precoTotal decimal(10,2) not null;

create table produto(
codigoProduto int not null primary key auto_increment,
nome varchar(150) not null,
preco decimal(8,2) not null,
srcImg varchar(80) not null
)engine = InnoDB;

create table itemsCompra(
compraCodigoCompra int not null,
produtoCodigoProduto int not null
)engine = InnoDB;

