const express = require('express');
const router = express.Router();
const db = require('../config/db');

router.get('/', async (req, res) => {
  try {
    const { category, featured } = req.query;
    let query = 'SELECT * FROM projects';
    let params = [];
    let conditions = [];
    if (category && category !== 'All') {
      conditions.push('category = ?');
      params.push(category);
    }
    if (featured === 'true') {
      conditions.push('featured = TRUE');
    }
    if (conditions.length > 0) {
      query += ' WHERE ' + conditions.join(' AND ');
    }
    query += ' ORDER BY created_at DESC';
    const [rows] = await db.query(query, params);
    res.json({ success: true, data: rows });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

router.get('/:id', async (req, res) => {
  try {
    const [rows] = await db.query('SELECT * FROM projects WHERE id = ?', [req.params.id]);
    if (rows.length === 0) return res.status(404).json({ success: false, message: 'Not found' });
    res.json({ success: true, data: rows[0] });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

router.post('/', async (req, res) => {
  try {
    const { title, description, category, tech_stack, project_url, client_name, status } = req.body;
    const [result] = await db.query(
      'INSERT INTO projects (title, description, category, tech_stack, project_url, client_name, status) VALUES (?, ?, ?, ?, ?, ?, ?)',
      [title, description, category, tech_stack, project_url, client_name, status || 'Completed']
    );
    res.json({ success: true, message: 'Project created', id: result.insertId });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

router.put('/:id', async (req, res) => {
  try {
    const { title, description, category, tech_stack, project_url, client_name, status } = req.body;
    await db.query(
      'UPDATE projects SET title=?, description=?, category=?, tech_stack=?, project_url=?, client_name=?, status=? WHERE id=?',
      [title, description, category, tech_stack, project_url, client_name, status, req.params.id]
    );
    res.json({ success: true, message: 'Project updated' });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

router.delete('/:id', async (req, res) => {
  try {
    await db.query('DELETE FROM projects WHERE id = ?', [req.params.id]);
    res.json({ success: true, message: 'Project deleted' });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

module.exports = router;
