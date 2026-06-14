const express = require('express');
const router = express.Router();
const db = require('../config/db');

router.get('/', async (req, res) => {
  try {
    const [rows] = await db.query('SELECT * FROM experiences ORDER BY order_index ASC');
    res.json({ success: true, data: rows });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

router.post('/', async (req, res) => {
  try {
    const { year_range, position, company, description, order_index } = req.body;
    const [result] = await db.query(
      'INSERT INTO experiences (year_range, position, company, description, order_index) VALUES (?, ?, ?, ?, ?)',
      [year_range, position, company, description, order_index || 0]
    );
    res.json({ success: true, id: result.insertId });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

router.put('/:id', async (req, res) => {
  try {
    const { year_range, position, company, description, order_index } = req.body;
    await db.query(
      'UPDATE experiences SET year_range=?, position=?, company=?, description=?, order_index=? WHERE id=?',
      [year_range, position, company, description, order_index, req.params.id]
    );
    res.json({ success: true, message: 'Updated' });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

router.delete('/:id', async (req, res) => {
  try {
    await db.query('DELETE FROM experiences WHERE id = ?', [req.params.id]);
    res.json({ success: true, message: 'Deleted' });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

module.exports = router;
