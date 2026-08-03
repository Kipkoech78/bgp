const { neon } = require('@neondatabase/serverless');

function getSql() {
  const connectionString = process.env.DATABASE_URL || process.env.POSTGRES_URL;
  if (!connectionString) {
    throw new Error('Missing DATABASE_URL or POSTGRES_URL');
  }
  return neon(connectionString);
}

async function ensureTable() {
  const sql = getSql();
  await sql`
    CREATE TABLE IF NOT EXISTS rsvps (
      id SERIAL PRIMARY KEY,
      full_name TEXT NOT NULL,
      attendance TEXT NOT NULL,
      guest_count INT NOT NULL,
      note TEXT,
      created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
    )
  `;
}

function isAuthorized(req) {
  const expected = process.env.ADMIN_TOKEN;
  if (!expected) return false;

  const fromHeader = req.headers['x-admin-token'];
  const fromQuery = req.query && req.query.token;
  return fromHeader === expected || fromQuery === expected;
}

module.exports = async function handler(req, res) {
  try {
    await ensureTable();
    const sql = getSql();

    if (req.method === 'POST') {
      const { fullName, attendance, guestCount, note } = req.body || {};

      if (!fullName || !attendance || !guestCount) {
        return res.status(400).json({ error: 'Missing required fields' });
      }

      await sql`
        INSERT INTO rsvps (full_name, attendance, guest_count, note)
        VALUES (${String(fullName)}, ${String(attendance)}, ${Number(guestCount)}, ${note ? String(note) : null})
      `;

      return res.status(201).json({ ok: true });
    }

    if (req.method === 'GET') {
      if (!isAuthorized(req)) {
        return res.status(401).json({ error: 'Unauthorized' });
      }

      const rows = await sql`
        SELECT id, full_name, attendance, guest_count, note, created_at
        FROM rsvps
        ORDER BY created_at DESC
      `;

      return res.status(200).json({ count: rows.length, rows });
    }

    return res.status(405).json({ error: 'Method not allowed' });
  } catch (err) {
    console.error('RSVP API error:', err && err.message ? err.message : err);
    return res.status(500).json({ error: 'Database request failed' });
  }
};
