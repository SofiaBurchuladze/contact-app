<h1>Contacts</h1>

<form method="GET">
    <!-- Search input -->
    <input type="text" name="search" placeholder="Search by name, surname, phone" value="{{ request('search') }}">

    <!-- Dropdown filters -->
    <select name="filter_field">
        <option value="">Filter by...</option>
        <option value="name" {{ request('filter_field') == 'name' ? 'selected' : '' }}>Name</option>
        <option value="surname" {{ request('filter_field') == 'surname' ? 'selected' : '' }}>Surname</option>
        <option value="phone_number" {{ request('filter_field') == 'phone_number' ? 'selected' : '' }}>Phone</option>
    </select>

    <select name="filter_value">
        <option value="">Select value...</option>
        @foreach($names as $name)
            <option value="{{ $name }}">{{ $name }}</option>
        @endforeach
        @foreach($surnames as $surname)
            <option value="{{ $surname }}">{{ $surname }}</option>
        @endforeach
        @foreach($phones as $phone)
            <option value="{{ $phone }}">{{ $phone }}</option>
        @endforeach
    </select>


    <button>Filter</button>
</form>

<a href="{{ route('contacts.create') }}">Add Contact</a>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Surname</th>
        <th>Phone Number</th>
        <th>Company</th>
        <th>Actions</th>
    </tr>
    @foreach($contacts as $contact)
        <tr>
            <td>{{ $contact->name }}</td>
            <td>{{ $contact->surname }}</td>
            <td>{{ $contact->phone_number }}</td>
            <td>{{ $contact->company }}</td>
            <td>
                <a href="{{ route('contacts.edit', $contact) }}">Edit</a>
                <form action="{{ route('contacts.destroy', $contact) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Delete?')">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
