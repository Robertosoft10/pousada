create database db_pousadax;
use db_pousadax;


CREATE TABLE tbl_clientes (
  id_cliente int(11) NOT NULL AUTO_INCREMENT,
  nome_cliente varchar(100),
  cpf_cliente varchar(100),
  email_cliente varchar(255),
  cadastro_cliente varchar(50),
  PRIMARY KEY (id_cliente)
);

CREATE TABLE tbl_quartos (
  id_quarto int(11) NOT NULL AUTO_INCREMENT,
  numero_quarto varchar(100),
  valor_quarto varchar(100),
  descricao_quarto varchar(500),
  cadastro_quarto varchar(255),
  PRIMARY KEY (id_quarto)
);
CREATE TABLE tbl_reservas (
  id_reserva int(11) NOT NULL AUTO_INCREMENT,
  cliente int(11),
  quarto int(11),
  tempo varchar(50),
  entrada varchar(50),
  FOREIGN KEY (cliente) REFERENCES tbl_clientes (id_cliente),
  FOREIGN KEY (quarto) REFERENCES tbl_quartos  (id_quarto),
  PRIMARY KEY (id_reserva)
);

CREATE TABLE tbl_usuarios (
  id_usuario int(11) NOT NULL AUTO_INCREMENT,
  nome_usuario varchar(100),
  email_usuario varchar(100),
  senha_usuario varchar(255),
  cadastro_usuario varchar(50),
  PRIMARY KEY (id_usuario)
);
