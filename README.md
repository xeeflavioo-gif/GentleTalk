<<<<<<< HEAD
# Welcome to your Expo app 👋

This is an [Expo](https://expo.dev) project created with [`create-expo-app`](https://www.npmjs.com/package/create-expo-app).

## Get started

1. Install dependencies

   ```bash
   npm install
   ```

2. Start the app

   ```bash
   npx expo start
   ```

In the output, you'll find options to open the app in a

- [development build](https://docs.expo.dev/develop/development-builds/introduction/)
- [Android emulator](https://docs.expo.dev/workflow/android-studio-emulator/)
- [iOS simulator](https://docs.expo.dev/workflow/ios-simulator/)
- [Expo Go](https://expo.dev/go), a limited sandbox for trying out app development with Expo

You can start developing by editing the files inside the **app** directory. This project uses [file-based routing](https://docs.expo.dev/router/introduction).

## Get a fresh project

When you're ready, run:

```bash
npm run reset-project
```

This command will move the starter code to the **app-example** directory and create a blank **app** directory where you can start developing.

### Other setup steps

- To set up ESLint for linting, run `npx expo lint`, or follow our guide on ["Using ESLint and Prettier"](https://docs.expo.dev/guides/using-eslint/)
- If you'd like to set up unit testing, follow our guide on ["Unit Testing with Jest"](https://docs.expo.dev/develop/unit-testing/)
- Learn more about the TypeScript setup in this template in our guide on ["Using TypeScript"](https://docs.expo.dev/guides/typescript/)

## Learn more

To learn more about developing your project with Expo, look at the following resources:

- [Expo documentation](https://docs.expo.dev/): Learn fundamentals, or go into advanced topics with our [guides](https://docs.expo.dev/guides).
- [Learn Expo tutorial](https://docs.expo.dev/tutorial/introduction/): Follow a step-by-step tutorial where you'll create a project that runs on Android, iOS, and the web.

## Join the community

Join our community of developers creating universal apps.

- [Expo on GitHub](https://github.com/expo/expo): View our open source platform and contribute.
- [Discord community](https://chat.expo.dev): Chat with Expo users and ask questions.

# My Backend (Laravel API)

Backend API for [Your App Name] built with Laravel + MySQL.

## Requirements
- PHP 8.2+
- Composer
- MySQL
- Laravel 11

## Installation

### 1. Clone the repo
```bash
git clone https://github.com/yourusername/my-backend.git
cd my-backend
```

### 2. Install dependencies
```bash
composer install
```

### 3. Copy the env file
```bash
cp .env.example .env
```

### 4. Generate app key
```bash
php artisan key:generate
```

### 5. Configure your `.env` file
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=my_backend_db
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Create the database
Create a MySQL database named `my_backend_db`

### 7. Run migrations
```bash
php artisan migrate
```

### 8. Install API support
```bash
php artisan install:api
```

### 9. Start the server
```bash
php artisan serve
```

## API URL
http://127.0.0.1:8000/api

## Tech Stack
- Laravel 11
- MySQL
- Laravel Sanctum (API Auth)
=======
# GentleTalk
>>>>>>> 817e2696bb174f7392ee6b6b42dbe15f51673e0d
