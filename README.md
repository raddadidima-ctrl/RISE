# RISE · From Potential to Professional

Football scouting dashboard by a four-student team at the Gifted Technical School for Girls in Madinah. **Dima Alraddadi** led the team and contributed to the PHP and JavaScript implementation. The team presented RISE in June 2026 as a first-year capstone in partnership with Al-Ansar FC.

## Explore a scouting decision

Compare two players side by side. Adjust an attribute such as sprint speed while holding the others fixed, then examine the change in the potential score. Save a candidate profile and generate a scouting report. The interface supports Arabic and English.

## How the score works

The application loads a linear regression intercept and 12 weights from [model_coefficients.json](model_coefficients.json). The [application code](index.php) combines these with player attributes to estimate potential. The repository contains the scoring implementation. Training data, a training pipeline and validation metrics are unavailable here. The two fictional profiles illustrate the interface and cannot establish predictive accuracy.

## Run locally

Use PHP 8.1+ with PDO MySQL and mbstring, and a local MySQL or MariaDB server. Create a dedicated database user with access to an empty database named `rise`. Import the schema once.

```bash
mysql -u rise_user -p rise < schema.sql
export RISE_DB_USER=rise_user
read -rs -p "Local database password: " RISE_DB_PASSWORD
export RISE_DB_PASSWORD
php -S 127.0.0.1:8080
```

Open http://127.0.0.1:8080 in your browser. Database defaults are 127.0.0.1 and rise. Set RISE_DB_HOST and RISE_DB_NAME to override them. The interface loads external fonts and JavaScript libraries.

## Public edition

The application, logo and model weights come from the original project. The database connector uses environment variables. The schema contains two fictional players and no original player or scouting records. Use locally with example data only. The demo has no user authentication.
