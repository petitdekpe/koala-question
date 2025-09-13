const sqlite3 = require('sqlite3').verbose();
const bcrypt = require('bcrypt');
const readline = require('readline');

const rl = readline.createInterface({
    input: process.stdin,
    output: process.stdout
});

const db = new sqlite3.Database('./questions.db');

function question(prompt) {
    return new Promise((resolve) => {
        rl.question(prompt, resolve);
    });
}

async function createAdmin() {
    try {
        console.log('=== Création d\'un compte administrateur ===\n');
        
        const username = await question('Nom d\'utilisateur: ');
        const password = await question('Mot de passe: ');
        
        if (!username || !password) {
            console.log('Erreur: Nom d\'utilisateur et mot de passe requis');
            process.exit(1);
        }
        
        if (password.length < 6) {
            console.log('Erreur: Le mot de passe doit contenir au moins 6 caractères');
            process.exit(1);
        }
        
        const passwordHash = await bcrypt.hash(password, 10);
        
        db.run('INSERT OR REPLACE INTO users (username, password_hash, role) VALUES (?, ?, ?)',
               [username, passwordHash, 'admin'], function(err) {
            if (err) {
                console.log('Erreur lors de la création:', err.message);
            } else {
                console.log(`\n✅ Administrateur "${username}" créé avec succès!`);
                console.log('Vous pouvez maintenant vous connecter à l\'interface d\'administration.');
            }
            
            db.close();
            rl.close();
        });
        
    } catch (error) {
        console.log('Erreur:', error.message);
        db.close();
        rl.close();
    }
}

createAdmin();