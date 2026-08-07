const { neon } = require('@neondatabase/serverless');

module.exports = async (req, res) => {
  if (req.method !== 'POST') {
    res.status(405).json({ success: false, message: 'Method not allowed' });
    return;
  }

  const databaseUrl = process.env.DATABASE_URL || process.env.POSTGRES_URL;
  if (!databaseUrl) {
    res.status(500).json({ success: false, message: 'Database is not configured' });
    return;
  }

  const payload = req.body && typeof req.body === 'object' ? req.body : {};
  const fullName = String(payload.fullName || '').trim();
  const attendance = String(payload.attendance || '').trim() || 'Joyfully yes';
  const note = String(payload.note || '').trim();
  let guestCount = Number(payload.guestCount || 1);

  if (!fullName) {
    res.status(400).json({ success: false, message: 'Full name is required' });
    return;
  }

  if (!Number.isFinite(guestCount) || guestCount < 1 || guestCount > 20) {
    guestCount = 1;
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

    await sql`
      INSERT INTO rsvps (full_name, attendance, guest_count, note)
      VALUES (${fullName}, ${attendance}, ${guestCount}, ${note})
    `;

    res.status(200).json({ success: true });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Could not save RSVP' });
  }
};
