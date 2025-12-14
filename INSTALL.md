# 📦 Guide d'installation - Projects Manager

## 🚀 Installation rapide

### Étape 1 : Récupérer le projet

```bash
git clone https://github.com/votre-utilisateur/projects-manager.git
cd projects-manager
```

### Étape 2 : Installer les dépendances

```bash
composer install
```

### Étape 3 : Créer le fichier de configuration

Lors de votre première visite, le fichier `config.php` sera créé automatiquement depuis `config-sample.php`.

**OU** vous pouvez le créer manuellement :

#### Sous Windows (PowerShell)
```powershell
Copy-Item config-sample.php config.php
```

#### Sous Windows (CMD)
```cmd
copy config-sample.php config.php
```

### Étape 4 : Personnaliser la configuration

Ouvrez `config.php` et ajustez les valeurs pour votre environnement WAMP :

#### 🔧 Chemins système

```php
// Ajustez selon votre version Apache
'vhosts_file' => 'C:/wamp64/bin/apache/apache2.4.62.1/conf/extra/httpd-vhosts.conf',

// Votre dossier de projets
'projects_file' => 'C:/Users/VotreNom/Projets/projects.json',
'base_projects_path' => 'C:/Users/VotreNom/Projets',

// Fichier hosts Windows
'hosts_file' => 'C:/Windows/System32/drivers/etc/hosts',
```

#### 🗄️ Outils MySQL

```php
// Ajustez selon votre version MySQL
'mysql_tools' => [
    'mysql' => 'C:/wamp64/bin/mysql/mysql9.1.0/bin/mysql.exe',
    'mysqldump' => 'C:/wamp64/bin/mysql/mysql9.1.0/bin/mysqldump.exe',
],
```

#### 🔑 Clé API TinyMCE (Éditeur de texte)

1. Créez un compte gratuit sur [https://www.tiny.cloud/](https://www.tiny.cloud/)
2. Obtenez votre clé API gratuite
3. Ajoutez-la dans `config.php` :

```php
'tinymce_api_key' => 'votre-cle-api-ici',
```

#### 🐘 Configuration PHP

```php
// Versions PHP disponibles dans WAMP
'php_versions' => [
    '8.3' => '983',  // Port FastCGI 9083
    '8.2' => '982',  // Port FastCGI 9082
    '8.1' => '981',  // Port FastCGI 9081
    '8.0' => '980',
    '7.4' => '974',
],
'default_php_version' => '8.3',
```

### Étape 5 : Initialiser la base de données

1. Démarrez WAMP Server
2. Accédez à : `http://localhost/projects_manager/public/welcome.php`
3. Remplissez le formulaire avec vos informations MySQL :
   - **Hôte** : `localhost` (par défaut)
   - **Port** : `3306` (par défaut)
   - **Utilisateur** : `root` (par défaut WAMP)
   - **Mot de passe** : _(laisser vide par défaut WAMP)_
   - **Schéma** : `projects_manager` (ou un autre nom)
4. Cliquez sur **"Initialiser la Base de Données"**

### Étape 6 : Accéder à l'application

Une fois l'installation terminée :
```
http://localhost/projects_manager/public/projects.php
```

---

## ⚠️ Dépannage

### Problème : "config.php not found"

**Solution** : Vérifiez que `config-sample.php` existe et que vous avez les permissions d'écriture dans le dossier.

### Problème : "mysqldump: command not found"

**Solution** : Vérifiez les chemins dans `mysql_tools` dans votre `config.php`. Les chemins doivent pointer vers votre installation WAMP.

### Problème : "Cannot connect to database"

**Solutions** :
- Vérifiez que WAMP est démarré (icône verte)
- Vérifiez les credentials MySQL dans `config.php`
- Testez la connexion avec phpMyAdmin : `http://localhost/phpmyadmin/`

### Problème : TinyMCE ne charge pas

**Solutions** :
- Vérifiez votre connexion Internet (TinyMCE est chargé depuis le CDN)
- Vérifiez que votre clé API est valide sur [tiny.cloud](https://www.tiny.cloud/)
- Vous pouvez désactiver TinyMCE temporairement : `'editor_type' => 'textarea'` dans `config.php`

### Problème : Erreur lors de la création de VHost

**Solutions** :
- Lancez VS Code ou votre éditeur **en tant qu'administrateur**
- Vérifiez les permissions sur les fichiers `httpd-vhosts.conf` et `hosts`
- Vérifiez les chemins dans `config.php`

---

## 🔒 Sécurité

### Fichiers sensibles

Le fichier `config.php` contient des informations sensibles :
- Credentials de base de données
- Clés API
- Chemins système personnels

---

## 📚 Après l'installation

Une fois l'application installée, consultez le [README.md](README.md) pour :
- 📖 Documentation complète des fonctionnalités
- 🎯 Guides d'utilisation
- 🛠️ Configuration avancée
- 🏗️ Structure du projet

---

## 🆘 Besoin d'aide ?

- 📧 Ouvrez une issue sur GitHub
- 📖 Consultez la [documentation complète](README.md)
- 💬 Vérifiez les [discussions GitHub](https://github.com/votre-utilisateur/projects-manager/discussions)
