# Jonas et le Mur Magique : l'application

Catalogue des épisodes de la série, installable sur téléphone (site statique, aucune compilation).
Adresse prévue : https://www.wall2touch.com/jonas-mur-magique/

## Ajouter une vidéo
Dépose le MP4 dans le dossier `videos/` du site, avec son nom actuel (…Episode03….mp4) : `videos.php` le trouve tout seul.

Ou, pour une vidéo YouTube :
Ouvre `videos.json` et colle le lien YouTube en face du numéro de l'épisode :

    "3": "https://youtu.be/xxxxxxxxxxx"

L'épisode passe alors de « Bientôt » à « Regarder ».

## Les fichiers
- `episodes.json` : numéros, titres et résumés
- `videos.json` : liens YouTube
- `img/` : miniatures, affiche et icônes

Création et scénario : Gautier Hayet. Production : SARL Jonas Browser High-Tech. Réalisation : Studio Pub&Créa.
