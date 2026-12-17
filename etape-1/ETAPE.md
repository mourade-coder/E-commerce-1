# Étape 1 : catégories

Ajouts : base SQLite (`database/init.php`, `schema.sql` avec la table `categorie`), `CategorieModel`.
Le menu, la bande verte, les vignettes et la colonne « Boutique » du footer viennent de la base.
Les nouveautés de l'accueil restent en dur jusqu'à l'étape 2.

Commit conseillé : `[etape-1] table categorie, CategorieModel, menu, bande, vignettes et footer dynamiques`

Vérifier : `sqlite3 database/shop.db "INSERT INTO categorie (nom, description, image) VALUES ('Accessoires', 'Sacs, casquettes et petits détails.', 'baner-right-image-04.jpg');"`
puis recharger : la 4e catégorie apparaît partout. Les liens /categorie/N donnent 404 jusqu'à l'étape 2.
Après un changement de schéma, supprimer `database/shop.db` pour qu'il soit recréé.
