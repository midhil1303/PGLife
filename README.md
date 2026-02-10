# PGLife

PG Life is a web application designed to help users find and explore Paying Guest (PG) accommodations in major Indian cities. The platform allows users to search for PGs by city, view property details, and manage their interests.

## Features

- **City-based Search**: Search for PGs in popular cities like Delhi, Mumbai, Bengaluru, and Hyderabad.
- **Property Listings**: Browse detailed listings with images, amenities, and pricing.
- **User Authentication**: Sign up and log in to manage your account.
- **Dashboard**: View and manage your interested properties.
- **Responsive Design**: Mobile-friendly interface built with Bootstrap.
- **Interactive UI**: React-based property list for a dynamic user experience.

## Technologies Used

- **Backend**: PHP
- **Frontend**: HTML, CSS, JavaScript
- **Framework**: Bootstrap 4
- **Icons**: FontAwesome
- **Fonts**: Google Fonts (Open Sans)
- **JavaScript Libraries**: jQuery
- **React**: Integrated React app for property listings
- **Database**: MySQL (assumed based on PHP connection)

## Project Structure

```
d:/PGLife/
├── index.php                 # Home page
├── property_list.php         # Property list page (with React integration)
├── property_detail.php       # Property detail page
├── dashboard.php             # User dashboard
├── logout.php                # Logout functionality
├── api/                      # API endpoints
│   ├── get_properties_by_city.php
│   ├── login_submit.php
│   ├── signup_submit.php
│   └── toggle_interested.php
├── css/                      # Stylesheets
│   ├── bootstrap.min.css
│   ├── common.css
│   ├── home.css
│   ├── property_list.css
│   ├── property_detail.css
│   └── dashboard.css
├── js/                       # JavaScript files
│   ├── bootstrap.min.js
│   ├── jquery.js
│   ├── common.js
│   ├── property_list.js
│   ├── property_detail.js
│   ├── dashboard.js
│   ├── 2.bb328bef.chunk.js
│   └── main.d86a88e7.chunk.js
├── img/                      # Images
│   ├── cities (delhi.png, mumbai.png, etc.)
│   ├── properties/           # Property images
│   ├── amenities/            # Amenity icons
│   └── other assets
├── includes/                 # PHP includes
│   ├── database_connect.php
│   ├── header.php
│   ├── footer.php
│   ├── head_links.php
│   ├── login_modal.php
│   └── signup_modal.php
└── react-app/                # React application source
    ├── src/
    ├── public/
    ├── package.json
    └── README.md
```

## Installation and Setup

1. **Clone the Repository**:
   ```
   git clone <repository-url>
   cd PGLife
   ```

2. **Database Setup**:
   - Ensure you have a MySQL database set up.
   - Update `includes/database_connect.php` with your database credentials.

3. **Web Server**:
   - Place the project files in your web server's root directory (e.g., htdocs for XAMPP).
   - Ensure PHP and MySQL are running.

4. **React App Setup** (if needed):
   ```
   cd react-app
   npm install
   npm run build
   ```
   The build files are already present in the `js/` directory.

5. **Access the Application**:
   - Open your browser and navigate to `http://localhost/PGLife` (adjust path as needed).

## Usage

- Visit the home page to search for PGs by city.
- Browse property listings and view details.
- Sign up or log in to mark properties as interested.
- Access your dashboard to manage interested properties.

## Contributing

1. Fork the repository.
2. Create a new branch for your feature.
3. Make your changes and test thoroughly.
4. Submit a pull request.

## License

This project is for educational purposes. Please check individual licenses for third-party libraries used.

## Contact

For questions or support, please contact the development team.
