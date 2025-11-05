# 🐘 Mini CRM en PHP Vanilla

Petit projet d’entraînement réalisé en PHP natif, histoire de me remettre dans le bain avant mon entrée en entreprise (E-Partenaire 💼).

Objectif : me réchauffer les doigts sur du PHP vanilla, sans framework, avant de passer à des projets plus structurés en MVC.

## 🎯 Objectif du projet

Ce mini CRM (très simple et non exhaustif) permet de :

- 🔍 Lister les contacts depuis une base MySQL

- ➕ Ajouter de nouveaux contacts

- ✏️ Modifier des fiches existantes

- ❌ Supprimer des contacts

- 🗂️ Trier par date, nom ou email (basique mais pratique)

Le tout, en PHP natif + un peu de TailwindCSS, pour garder les bases propres sans se reposer sur un framework.

## 🧱 Technologies utilisées

- PHP 8.2+

- MySQL

- HTML / TailwindCSS (via CDN)

- VS Code

- WAMP (en local)

## ⚙️ Installation locale

- Clone le projet :

git clone https://github.com/MrFOX17000/mini-crm
cd mini-crm

- Copie le fichier de config :

cp inc/db.example.php inc/db.php

- Configure tes accès à la base de données dans inc/db.php

- Crée la base mini_crm et exécute le script SQL fourni dans data/

- Lance ton serveur local :

Soit via WAMP

Soit avec PHP -> php -S localhost:8000

- Accède au projet sur http://localhost/mini-crm

## 🧩 Structure du projet

mini-crm/
│
├── inc/
│ ├── db.php # Connexion à la base (non versionné)
│
├── assets/
│ └── style.css # (peu utilisé, Tailwind via CDN)
│
├── data/
│ └── mini_crm.sql # Structure de la BDD
│
├── index.php # Liste des contacts
├── add.php # Ajout d’un contact
├── edit.php # Modification
├── delete.php # Suppression
└── README.md

## 🧠 But personnel

Ce projet a été fait rapidement, sans prétention, pour :

- Reprendre mes réflexes PHP natif avant mon alternance

- Me remettre à manipuler des CRUD, formulaires, et la logique serveur

- Préparer le terrain pour mes prochains petits projets en MVC PHP maison

---> 🎯 Le but n’est pas d’avoir un code parfait, mais de progresser et de me remettre dans le rythme du dev back.

## 🚀 Suite prévue

Prochaine étape 👉

- Créer de petits projets en architecture MVC (toujours en PHP vanilla) !!

## 👨‍💻 Auteur

Mathias Renard
Développeur web en formation CDA chez Dawan Marseille / alternant chez E-Partenaire
