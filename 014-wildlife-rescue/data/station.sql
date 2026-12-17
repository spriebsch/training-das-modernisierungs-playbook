DROP TABLE IF EXISTS journal;
DROP TABLE IF EXISTS animal;
DROP TABLE IF EXISTS pen;
DROP TABLE IF EXISTS species;

CREATE TABLE species (
    code TEXT PRIMARY KEY,
    label TEXT UNIQUE NOT NULL,
    kind TEXT NOT NULL
);
CREATE TABLE pen (
    id INTEGER PRIMARY KEY,
    title TEXT NOT NULL,
    kind TEXT NOT NULL,
    capacity INTEGER NOT NULL,
    closed INTEGER DEFAULT 0
);
CREATE TABLE animal (
    id INTEGER PRIMARY KEY,
    name TEXT NOT NULL,
    art TEXT REFERENCES species(code),
    origin TEXT NOT NULL,
    reason TEXT NOT NULL,
    arrived TEXT NOT NULL DEFAULT (date('now','localtime')),
    box INTEGER REFERENCES pen(id),
    state INTEGER NOT NULL DEFAULT 10,
    vet TEXT DEFAULT 'N',
    hold_until TEXT,
    departed TEXT,
    destination TEXT
);
CREATE TABLE journal (
    id INTEGER PRIMARY KEY,
    nr INTEGER REFERENCES animal(id),
    stamp TEXT DEFAULT (datetime('now','localtime')),
    action TEXT NOT NULL,
    old_box INTEGER REFERENCES pen(id),
    new_box INTEGER REFERENCES pen(id),
    memo TEXT NOT NULL
);
CREATE INDEX animal_box ON animal(box);
CREATE INDEX journal_nr ON journal(nr, stamp);

INSERT INTO species VALUES
('IG','Braunbrustigel','B'), ('EH','Eichhörnchen','B'), ('FH','Feldhase','B'),
('TF','Turmfalke','V'), ('WK','Waldkauz','V'), ('MS','Mauersegler','V');
INSERT INTO pen VALUES
(1,'Quarantäne Süd','*',5,0), (2,'Gartenhaus','B',5,0),
(3,'Obstwiese','B',4,0), (4,'Flughalle','V',6,0),
(5,'Waldvoliere','V',2,0), (6,'Wintergarten','*',8,1),
(7,'Hasenwiese','B',3,0), (8,'Kleinsäugerhaus','B',4,0);

WITH stock(name,art,origin,reason,days,box,state,vet,hold) AS (VALUES
('Moos','IG','Westpark','Schnittverletzung',42,3,30,'J',-3),
('Klee','IG','Giesing','Untergewicht',18,2,20,'N',NULL),
('Pico','TF','Sendling','Fensteranflug',26,4,30,'J',2),
('Lotte','WK','Grünwald','Flügelbruch',67,5,30,'J',NULL),
('Borke','WK','Pullach','Kollision',31,5,20,'N',NULL),
('Nuss','EH','Haidhausen','Nestverlust',29,8,30,'J',0),
('Fips','EH','Haidhausen','Nestverlust',29,8,20,'N',-1),
('Flocki','FH','Feldmoching','Mähunfall',5,1,10,'N',NULL),
('Mira','MS','Altstadt','Erschöpfung',8,4,20,'N',NULL),
('Rudi','IG','Laim','Parasiten',19,2,30,'J',4),
('Flitz','FH','Aubing','Verwaist',35,7,30,'J',-6),
('Luft','TF','Bogenhausen','Kollision',1,1,10,'N',NULL),
('Bim','IG','Laim','Untergewicht',23,2,20,'N',NULL),
('Birke','IG','Pasing','Dehydrierung',15,3,30,'J',NULL))
INSERT INTO animal(name,art,origin,reason,arrived,box,state,vet,hold_until)
SELECT name,art,origin,reason,date('now','localtime','-'||days||' days'),box,state,vet,
       date('now','localtime',hold||' days') FROM stock;

INSERT INTO journal(nr,stamp,action,new_box,memo)
SELECT id, arrived||' 09:30:00','IN',1,reason FROM animal;
INSERT INTO journal(nr,stamp,action,old_box,new_box,memo)
SELECT id, date(arrived,'+4 days')||' 10:15:00','MV',1,box,'Quarantäne beendet'
FROM animal WHERE box<>1;

WITH RECURSIVE archive(n) AS (SELECT 1 UNION ALL SELECT n+1 FROM archive WHERE n<96)
INSERT INTO animal(name,art,origin,reason,arrived,state,vet,departed,destination)
SELECT 'Archiv '||n,
       CASE n%5 WHEN 0 THEN 'TF' WHEN 1 THEN 'EH' WHEN 2 THEN 'FH' WHEN 3 THEN 'WK' ELSE 'IG' END,
       CASE n%3 WHEN 0 THEN 'Harlaching' WHEN 1 THEN 'Solln' ELSE 'Freising' END,
       CASE n%2 WHEN 0 THEN 'Erschöpfung' ELSE 'Verletzung' END,
       date('now','localtime','-'||(n*5+10+n%31)||' days'),90,'J',
       date('now','localtime','-'||(n*5)||' days'),
       CASE n%4 WHEN 0 THEN 'Isarauen' WHEN 1 THEN 'Forstenrieder Park' WHEN 2 THEN 'Englischer Garten' ELSE 'Freisinger Moos' END
FROM archive;
INSERT INTO journal(nr,stamp,action,new_box,memo)
SELECT id, arrived||' 12:00:00','IN',1,reason FROM animal WHERE state=90;
INSERT INTO journal(nr,stamp,action,old_box,memo)
SELECT id, departed||' 17:00:00','OUT',1,destination FROM animal WHERE state=90;
