const { neon } = require('@neondatabase/serverless');

module.exports = async (req, res) => {
  if (req.method !== 'GET') {
    res.status(405).json({ success: false, message: 'Method not allowed' });
    return;
  }

  const adminKey = process.env.ADMIN_KEY;
  const key = String((req.query && req.query.key) || '');

  if (!adminKey || !key || key !== adminKey) {
    res.status(403).json({ success: false, message: 'Forbidden' });
    return;
  }

  const databaseUrl = process.env.DATABASE_URL || process.env.POSTGRES_URL;
  if (!databaseUrl) {
    res.status(500).json({ success: false, message: 'Database is not configured' });
    return;
  }

  const sql = neon(databaseUrl);

  try {
    await sql`
      CREATE TABLE IF NOT EXISTS rsvps (
        id SERIAL PRIMARY KEY,
        full_name VARCHAR(140) NOT NULL,
        attendance VARCHAR(60) NOT NULL,
        guest_count SMALLINT NOT NULL,
        note TEXT,
        submitted_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
      )
    `;

    const rows = await sql`
      SELECT id, full_name, attendance, guest_count, note, submitted_at
      FROM rsvps
      ORDER BY submitted_at DESC
    `;

    res.status(200).json({ success: true, rows });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Could not load RSVPs' });
  }
};
