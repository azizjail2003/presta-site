# NutriSport - PrestaShop Installation (Partie 2)

Ce repository contient l'environnement Dockerisé de PrestaShop 8.1 avec la customisation du thème Hummingbird demandée dans le cas pratique (Partie 2).
Auteur : **abdelaziz jail** <jailabdelaziz@icloud.com>

## 🚀 Prérequis

- **Docker** et **Docker Compose**
- Les ports `8090` et `3308` libres sur votre machine hôte.

## 🛠️ Installation et Démarrage

1. Clonez ce dépôt sur votre machine locale.
2. Copiez le fichier `.env.example` en `.env` :
   ```bash
   cp .env.example .env
   ```
3. Lancez les conteneurs Docker (PrestaShop se téléchargera et s'installera automatiquement) :
   ```bash
   docker compose up -d
   ```
4. **Attention :** Le premier lancement peut prendre plusieurs minutes car PrestaShop va extraire ses fichiers internes et installer la base de données. Vous pouvez suivre l'avancement avec :
   ```bash
   docker compose logs -f prestashop
   ```
   Attendez de voir un message confirmant que le serveur Apache est prêt.

## 🔑 Accès

- **Front Office (Site Public)**
  👉 [http://localhost:8090](http://localhost:8090)
- **Back Office (Administration)**
  👉 [http://localhost:8090/admin-dev](http://localhost:8090/admin-dev)

**Identifiants par défaut du Back Office :**
- `Email` : admin@nutrisport.com
- `Mot de passe` : Admin12345!

## 📦 Commandes Utiles

- **Arrêter le serveur** : `docker compose down`
- **Voir les logs live** : `docker compose logs -f`
- **Accéder au bash du conteneur** : `docker compose exec prestashop /bin/bash`
- **Vider le cache PrestaShop** : `docker compose exec prestashop php bin/console cache:clear`
