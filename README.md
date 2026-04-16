## Portfolio Website

My personal website showcasing my projects, education and skills. 

## Prerequisites

- [Docker and Docker Compose](https://docs.docker.com/get-docker/)

## Getting Started

1. Clone the repository

```bash
git clone https://github.com/git-cameron/Portfolio.git
```

2. Setup the environment variables

    Copy **.env.example** and rename to **.env**

    Edit **.env** with your database details

3. Start the container

```bash
docker compose up -d --build
```
- On subsequent starts, run:

```bash
docker compose up -d
```

4. Create an admin account

    Navigate to http://localhost/signup and create an account

    Run the following, replacing your@email.com with the email you used to create the account.

    ```bash
    docker compose exec db mariadb -u root -p portfolio -e "UPDATE users SET is_admin = TRUE WHERE email = 'your@email.com';"
    ```

    You will be prompted for the root password (**DB_ROOT_PASSWORD** in **.env**)

5. To stop the container / website run:

```bash
docker compose down
```

- Alternatively to stop the container / website and delete the database run:

```bash
docker compose down -v
```