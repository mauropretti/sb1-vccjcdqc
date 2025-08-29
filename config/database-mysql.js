const mysql = require('mysql2/promise');

const dbConfig = {
    host: process.env.DB_HOST || 'localhost',
    user: process.env.DB_USER || 'root',
    password: process.env.DB_PASSWORD || '',
    database: process.env.DB_NAME || 'mtti03_db',
    waitForConnections: true,
    connectionLimit: 10,
    queueLimit: 0
};

class MySQLDatabase {
    constructor() {
        this.pool = mysql.createPool(dbConfig);
        this.initTables();
    }

    async initTables() {
        try {
            // Crear tabla de usuarios
            await this.pool.execute(`
                CREATE TABLE IF NOT EXISTS users (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    username VARCHAR(50) UNIQUE NOT NULL,
                    password VARCHAR(255) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            `);

            // Crear tabla de contenido
            await this.pool.execute(`
                CREATE TABLE IF NOT EXISTS content (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    section VARCHAR(50) NOT NULL,
                    title VARCHAR(255),
                    content TEXT,
                    image_url VARCHAR(500),
                    order_index INT DEFAULT 0,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                )
            `);

            // Crear tabla de servicios
            await this.pool.execute(`
                CREATE TABLE IF NOT EXISTS services (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    title VARCHAR(255) NOT NULL,
                    description TEXT,
                    icon VARCHAR(100),
                    price VARCHAR(100),
                    features TEXT,
                    active TINYINT DEFAULT 1,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            `);

            // Crear tabla de portfolio
            await this.pool.execute(`
                CREATE TABLE IF NOT EXISTS portfolio (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    title VARCHAR(255) NOT NULL,
                    description TEXT,
                    image_url VARCHAR(500),
                    project_url VARCHAR(500),
                    technologies VARCHAR(500),
                    category VARCHAR(100),
                    featured TINYINT DEFAULT 0,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            `);

            console.log('Tablas MySQL creadas correctamente');
        } catch (error) {
            console.error('Error creando tablas MySQL:', error);
        }
    }

    async query(sql, params = []) {
        try {
            const [rows] = await this.pool.execute(sql, params);
            return rows;
        } catch (error) {
            console.error('Error en consulta MySQL:', error);
            throw error;
        }
    }

    async close() {
        await this.pool.end();
    }
}

module.exports = MySQLDatabase;