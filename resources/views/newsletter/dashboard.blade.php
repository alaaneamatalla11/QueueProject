<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Newsletter Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f3f4f6;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
      padding: 40px;
    }

    .container {
      width: 100%;
      max-width: 800px;
      display: flex;
      flex-direction: column;
      gap: 30px;
    }

    .card {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .card h2, .card h3 {
      margin-bottom: 15px;
      color: #333;
    }

    /* ====== FORM ====== */
    .form-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
      color: #444;
    }

    input[type="text"],
    textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      transition: border-color 0.3s;
    }

    input[type="text"]:focus,
    textarea:focus {
      border-color: #4f46e5;
      outline: none;
    }

    button {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, #4f46e5, #6d28d9);
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: transform 0.2s, box-shadow 0.2s;
    }

    button:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    /* ====== STATS ====== */
    .stats p {
      margin: 8px 0;
      font-size: 15px;
      color: #555;
      padding: 10px;
      border-radius: 8px;
    }

    .stats p.total {
      background: #e0f2fe;
      color: #0369a1;
      font-weight: bold;
    }
    .stats p.sent {
      background: #dcfce7;
      color: #15803d;
    }
    .stats p.pending {
      background: #fef9c3;
      color: #a16207;
    }
    .stats p.failed {
      background: #fee2e2;
      color: #b91c1c;
    }

    /* ====== LIST ====== */
    ul {
      list-style: none;
      padding: 0;
    }

    ul li {
      background: #f9fafb;
      margin-bottom: 8px;
      padding: 10px;
      border-radius: 6px;
      font-size: 14px;
      color: #444;
      border: 1px solid #e5e7eb;
      transition: background 0.2s;
    }

    ul li:hover {
      background: #eef2ff;
    }
  </style>
</head>
<body>

  <div class="container">

    <!-- Send Newsletter Form -->
    <div class="card">
      <h2>📧 Send Newsletter</h2>
      <form action="{{ route('sendNewsletter') }}" method="POST">
        @csrf
        <div class="form-group">
          <label>Subject</label>
          <input type="text" name="subject" required placeholder="Enter newsletter subject">
        </div>
        <div class="form-group">
          <label>Message</label>
          <textarea name="message" rows="5" required placeholder="Write your message..."></textarea>
        </div>
        <button type="submit">🚀 Send to All Subscribers</button>
      </form>
    </div>

    <!-- Newsletter Status -->
    <div class="card">
      <h2>📊 Newsletter Status</h2>
      <div class="stats">
        <p class="total">👥 Total Subscribers: {{ $total }}</p>
        <p class="sent">✓ Sent: {{ $sent }}</p>
        <p class="pending">⏳ Pending: {{ $pending }}</p>
        <p class="failed">✗ Failed: {{ $failed }}</p>
      </div>
    </div>

    <div class="card">
        <h3>📰 Recent Newsletters</h3>
        <ul>
          @foreach($recent as $n)
            <li>
              "{{ $n->subject }}" - Sent {{ $n->created_at->format('M d') }} -
              {{ $n->delivered }}/{{ $n->total }} delivered
              @if($n->failed > 0)
                - ❌ {{ $n->failed }} failed
              @endif
            </li>
          @endforeach
        </ul>
      </div>




  </div>

</body>
</html>
