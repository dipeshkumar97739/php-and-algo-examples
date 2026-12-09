CREATE TABLE train_type (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(200) NOT NULL,
  description VARCHAR(255)
);

CREATE TABLE train_station (
  id INT PRIMARY KEY AUTO_INCREMENT,
  station_name VARCHAR(200) NOT NULL,
  description VARCHAR(255)
);

CREATE TABLE train (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(200) NOT NULL,
  type INT NOT NULL,
  train_from INT NOT NULL,
  train_to INT NOT NULL,

  CONSTRAINT fk_train_type FOREIGN KEY (type)
    REFERENCES train_type(id),

  CONSTRAINT fk_train_from_station FOREIGN KEY (train_from)
    REFERENCES train_station(id),

  CONSTRAINT fk_train_to_station FOREIGN KEY (train_to)
    REFERENCES train_station(id)
);

INSERT INTO train_type (name, description) VALUES
('EXP', 'Express Train'),
('SPL', 'Special Train'),
('INT', 'Intercity Train'),
('LOC', 'Local Passenger Train');


INSERT INTO train_station (station_name, description) VALUES
('Mumbai Central', 'Major station in Mumbai'),
('Delhi Junction', 'Central station of Delhi'),
('Ahmedabad Junction', 'Main station in Ahmedabad'),
('Pune Junction', 'Main station in Pune'),
('Surat Station', 'Major station in Gujarat');


INSERT INTO train (name, type, train_from, train_to) VALUES
('Mumbai–Delhi Express', 1, 1, 2),
('Ahmedabad–Surat Passenger', 4, 3, 5),
('Delhi–Pune Intercity', 3, 2, 4),
('Mumbai–Pune Special', 2, 1, 4),
('Surat–Mumbai Local', 4, 5, 1);


-- How to Select query to get train from and to statio name bases on this query ?

select ty.name, ts.station_name as train_from, ts2.station_name as train_to from train as t join train_type as ty on t.type = ty.id 
join train_station as ts on t.train_from = ts.id
join train_station as ts2 on t.train_to = ts2.id;


SELECT
    t.name AS train_name,

    (SELECT name 
     FROM train_type 
     WHERE id = t.type) AS train_type,

    (SELECT station_name 
     FROM train_station 
     WHERE id = t.train_from) AS train_from,

    (SELECT station_name 
     FROM train_station 
     WHERE id = t.train_to) AS train_to

FROM train t;
