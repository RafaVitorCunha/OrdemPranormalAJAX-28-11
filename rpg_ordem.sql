CREATE TABLE IF NOT EXISTS classe (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS origem (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS personagem (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  idade INT NOT NULL,
  nex INT NOT NULL,
  classe_id INT NOT NULL,
  origem_id INT NOT NULL,
  historia TEXT NOT NULL,
  CONSTRAINT fk_classe FOREIGN KEY (classe_id) REFERENCES classe(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_origem FOREIGN KEY (origem_id) REFERENCES origem(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

INSERT INTO classe (nome) VALUES
('Combatente'),
('Ocultista'),
('Especialista');

INSERT INTO origem (nome) VALUES
('Acadêmico'),
('Agente de Saúde'),
('Amnésico'),
('Artista'),
('Atleta'),
('Cientista Forense'),
('Criminoso'),
('Cultista Arrependido'),
('Engenheiro'),
('Executivo'),
('Investigador'),
('Lutador'),
('Magnata'),
('Mercenário'),
('Militar'),
('Operário'),
('Policial'),
('Professor'),
('Religioso'),
('Servidor Público'),
('T.I.'),
('Trambiqueiro'),
('Universitário'),
('Vítima');