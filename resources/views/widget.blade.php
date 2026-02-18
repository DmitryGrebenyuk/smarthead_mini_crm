<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feedback Widget</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-start p-3">
<div class="shadow rounded bg-white p-3 w-100" style="max-width:400px;">
    <h3>Send a Ticket</h3>
    <div id="alert" class="alert d-none"></div>
    <form id="ticketForm">
        <div class="mb-3">
            <label for="customer_name" class="form-label">Name</label>
            <input type="text" class="form-control" id="customer_name" name="customer_name" required>
        </div>
        <div class="mb-3">
            <label for="customer_email" class="form-label">Email</label>
            <input type="email" class="form-control" id="customer_email" name="customer_email" required>
        </div>
        <div class="mb-3">
            <label for="customer_phone" class="form-label">Phone</label>
            <input type="tel" class="form-control" id="customer_phone" name="customer_phone" required>
        </div>
        <div class="mb-3">
            <label for="subject" class="form-label">Subject</label>
            <input type="text" class="form-control" id="subject" name="subject" required>
        </div>
        <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" id="message" name="message" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label for="files" class="form-label">Attach files</label>
            <input type="file" class="form-control" id="files" name="files[]" multiple>
        </div>
        <button type="submit" class="btn btn-primary">Send</button>
    </form>
</div>

<script src="{{ asset('js/widget.js') }}"></script>

</body>
</html>
