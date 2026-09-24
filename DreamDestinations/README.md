## Installatie (XAMPP/MAMP)

1. Zet de map `DreamDestinations` in je `htdocs`-map (XAMPP) of `htdocs`/`Sites` (MAMP).
2. Start Apache en MySQL vanuit het XAMPP/MAMP-configuratiescherm.
3. Open **phpMyAdmin** (meestal `http://localhost/phpmyadmin`).
4. Ga naar het tabblad **Importeren** (of **SQL**) en importeer `database.sql`.
   Dit maakt de database `destinations` aan met een tabel met dezelfde naam, hier worden ook gelijk de juiste gegevens ingezet.  
5. Open de site in je browser via je local host. 

Als je een ander MySQL-wachtwoord dan de standaard lege XAMPP-instelling gebruikt,
pas dit dan aan in `includes/db.php` (`$db_wachtwoord`).

## Overige informatie 

De navigatie pagina's zijn (behalve home) nog nergens aan gelinkt dit zult u nog moeten doen zodra deze pagina's gemaakt zijn. Dit doe je gemakkelijk door de '#' in de href aan te passen naar de link naar de juiste pagina. 

## Mappenstructuur

```
DreamDestinations/
├── Documentatie/ 
	└── alle documenten met mbt de opdracht
├── includes/
│   └── db.php             
├── images/ 
	├── destinations/		
		└── locatie afbeeldingen
	├── hero.jpg
	└── Logo 
├── index.php              
└── database.sql           
```

