
<!DOCTYPE html>
<html>
<head>
    <title>Edit Workshop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 40px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .error {
            color: red;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Edit Workshop</h2>

    <form action="{{ route('workshops.update', $workshop->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Workshop Title</label>
        <input type="text" name="title"
               value="{{ old('title', $workshop->title) }}">

        @error('title')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Description</label>
        <textarea name="description" rows="4">{{ old('description', $workshop->description) }}</textarea>

        @error('description')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Date</label>
        <input type="date" name="date"
               value="{{ old('date', $workshop->date) }}">

        @error('date')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Location</label>
        <input type="text" name="location"
               value="{{ old('location', $workshop->location) }}">

        @error('location')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Capacity</label>
        <input type="number" name="capacity"
               value="{{ old('capacity', $workshop->capacity) }}">

        @error('capacity')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Update Workshop</button>

    </form>

</div>

</body>
</html>
