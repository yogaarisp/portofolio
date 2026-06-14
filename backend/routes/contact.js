const express = require('express');
const router = express.Router();
const { body, validationResult } = require('express-validator');
const db = require('../config/db');

router.post('/',
  [
    body('name').trim().notEmpty().withMessage('Nama harus diisi'),
    body('email').isEmail().withMessage('Email tidak valid'),
    body('message').trim().notEmpty().withMessage('Pesan harus diisi')
  ],
  async (req, res) => {
    const errors = validationResult(req);
    if (!errors.isEmpty()) {
      return res.status(400).json({ success: false, errors: errors.array() });
    }
    const { name, email, message } = req.body;
    try {
      await db.query(
        'INSERT INTO messages (name, email, message) VALUES (?, ?, ?)',
        [name, email, message]
      );
      res.json({ success: true, message: 'Pesan berhasil dikirim!' });
    } catch (error) {
      res.status(500).json({ success: false, message: 'Gagal mengirim pesan' });
    }
  }
);

module.exports = router;
