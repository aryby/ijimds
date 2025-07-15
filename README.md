# International Journal of Intelligent Management and Data Systems  (IJIMDS)

<p align="center">
<img src="public/assets/images/IJIMDS.png" alt="International Journal of Intelligent Management and Data Systems Logo" width="200">
</p>

<p align="center">
<strong>International Journal of Intelligent Management and Data Systems </strong><br>
ISSN: 3009-576X | Official Scientific Research Discovery (SRD) Publication
</p>

## About IJIMDS

The International Journal of Intelligent Management and Data Systems  (IJIMDS) is a prestigious academic journal that serves as a scholarly platform for researchers, academics, and practitioners in the fields of economics and management. Our journal facilitates the dissemination of cutting-edge research, innovative insights, and transformative ideas that shape the future of economic decision-making.

### Key Features

- **Peer-reviewed academic journal** with rigorous editorial standards
- **Open access platform** for global knowledge sharing
- **Multi-disciplinary approach** covering economics and management
- **International editorial board** with renowned scholars
- **Rapid publication process** with efficient review cycles
- **Digital-first approach** with modern web platform

## Technology Stack

This project is built using modern web technologies:

- **Backend**: Laravel 11 (PHP 8.2+)
- **Frontend**: Bootstrap 5, Alpine.js
- **Database**: MySQL/PostgreSQL
- **Asset Building**: Vite
- **Authentication**: Laravel Breeze
- **Styling**: Custom CSS with Bootstrap 5

## Features

### For Authors
- **Easy manuscript submission** with file upload support
- **Real-time submission tracking** and status updates
- **Author dashboard** for managing submissions
- **Review process transparency** with detailed feedback
- **Publication timeline** tracking

### For Reviewers
- **Review assignment management**
- **Online review interface**
- **Comment and feedback system**
- **Review history tracking**

### For Editors
- **Comprehensive admin dashboard**
- **Manuscript workflow management**
- **Reviewer assignment tools**
- **Publication scheduling**
- **Analytics and reporting**

### For Readers
- **Open access to published articles**
- **Advanced search and filtering**
- **Citation tracking**
- **Email alerts for new publications**
- **Mobile-responsive design**

## Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL or PostgreSQL
- Web server (Apache/Nginx)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd ijimds
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database**
   Edit `.env` file with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ijimds
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run migrations and seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Build assets**
   ```bash
   npm run build
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

## Default Login Credentials

The system comes with pre-seeded users for testing:

- **Admin User**: `admin@ijimds.org` / `password`
- **Editor User**: `editor@ijimds.org` / `password`
- **Reviewer User**: `reviewer@ijimds.org` / `password`

## Project Structure

```
ijimds/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          # Admin panel controllers
│   │   ├── Auth/           # Authentication controllers
│   │   └── Frontend/       # Public site controllers
│   ├── Models/             # Eloquent models
│   └── View/Components/    # Blade components
├── database/
│   ├── migrations/         # Database migrations
│   └── seeders/           # Database seeders
├── resources/
│   ├── views/
│   │   ├── admin/         # Admin panel views
│   │   ├── auth/          # Authentication views
│   │   ├── frontend/      # Public site views
│   │   └── components/    # Reusable components
│   ├── css/              # Stylesheets
│   └── js/               # JavaScript files
└── routes/
    └── web.php           # Web routes
```

## Key Models

- **User**: System users with role-based access
- **Article**: Published articles with metadata
- **Issue**: Journal issues and volumes
- **Author**: Article authors and contributors
- **Category**: Article categories and topics
- **Submission**: Manuscript submissions and workflow

## Contributing

We welcome contributions from the academic community. Please follow these guidelines:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## Editorial Board

Our editorial board consists of distinguished scholars and researchers from leading institutions worldwide. The board ensures the highest standards of academic rigor and peer review.

## Publication Ethics

International Journal of Intelligent Management and Data Systems adheres to the highest standards of publication ethics:

- **Plagiarism detection** and prevention
- **Conflict of interest** disclosure
- **Data integrity** and reproducibility
- **Author guidelines** and standards
- **Reviewer guidelines** and confidentiality

## Contact Information

- **Email**: contact.emd@scird.org
- **Website**: [International Journal of Intelligent Management and Data Systems Journal](https://scird.org/ijimds)
- **ISSN**: 3009-576X

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Acknowledgments

- **Scientific Research Discovery (SRD)** for institutional support
- **Laravel Framework** for the robust backend foundation
- **Bootstrap** for the responsive frontend framework
- **Academic community** for continuous feedback and improvement

---

<p align="center">
<strong>Advancing Knowledge in Economic and Management Decision-Making</strong>
</p> 