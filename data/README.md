# Seeds pour les Types d'Animaux

Ce dossier contient plusieurs méthodes pour charger 20 types d'animaux dans votre base de données.

## 🎯 Types d'animaux inclus

1. **Félins** - Chats, lions, tigres, panthères
2. **Poissons** - Animaux aquatiques à branchies
3. **Oiseaux** - Animaux à plumes et à ailes
4. **Reptiles** - Serpents, lézards, tortues, crocodiles
5. **Amphibiens** - Grenouilles, crapauds, salamandres
6. **Mammifères marins** - Baleines, dauphins, phoques
7. **Primates** - Singes, gorilles, chimpanzés
8. **Rongeurs** - Souris, rats, écureuils, castors
9. **Carnivores** - Animaux se nourrissant de viande
10. **Herbivores** - Animaux se nourrissant de végétaux
11. **Insectes** - Abeilles, fourmis, papillons
12. **Arachnides** - Araignées, scorpions, acariens
13. **Mollusques** - Escargots, moules, poulpes
14. **Crustacés** - Crabes, homards, crevettes
15. **Céphalopodes** - Pieuvres, calmars, seiches
16. **Échinodermes** - Étoiles de mer, oursins
17. **Cnidaires** - Méduses, coraux, anémones
18. **Vers** - Vers de terre, vers parasites
19. **Annélides** - Vers segmentés
20. **Arthropodes** - Groupe le plus diversifié

## 🚀 Méthodes de chargement

### 1. Commande Symfony (Recommandée)

```bash
php bin/console app:load-types
```

### 2. Fichier SQL

```bash
mysql -u root -p blog_animals < data/types_seeds.sql
```

### 3. Script PHP

```bash
php scripts/load_types.php
```

### 4. Import manuel

Vous pouvez aussi importer le fichier `types_data.json` dans votre application pour une gestion plus flexible.

## ✅ Vérification

Après le chargement, vous pouvez vérifier que les types ont été ajoutés :

```sql
SELECT * FROM type ORDER BY name;
```

## 🔄 Réinitialisation

Pour vider la table et recommencer :

```sql
DELETE FROM type;
```

Puis relancer une des méthodes de chargement ci-dessus.
