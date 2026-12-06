## instalatie
het instalatie proces gaat er vanuit dat je MAMP hebt geinstalleerd
1. zet de map `opdracht B` in je `htdocs`
2. start je server via je MAMP configuratie scherm
3. Open phpMyAdmin (meestald via: `http://localhost/phpMyAdmin/`)
4. maak een tabel met een eigen naam, deze moet je later in `db.php` invoeren
5. importeer vervolgens de tabellen plus de gegevens. 
6. zorg dat je `includes/example.db.php` kopieert en hernoemt naar `db.php` en dat de gegevens overeen komen met die van jou, als je wilt controleren of de verbinding goed is gemaakt haal de `//` weg voor `// echo "Connected successfully";`
7. open de website in je browser via je local host

## mappen structuur
```
opdracht B/
|--includes/
|    |--db.php
|--index.php
|--overzicht.php
|--style.css
```