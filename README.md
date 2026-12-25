# Docker Assignment – PHP Task Manager

## Project Description

A simple Task Manager application built with PHP and SQLite, containerized using Docker and orchestrated using Docker Compose.

The application allows users to:
- Create tasks.
- View all tasks.
- Mark tasks as completed or pending.
- Delete tasks.

## Technologies Used

- PHP 8.3
- Apache
- SQLite
- Docker
- Docker Compose

## Project Structure

```text
docker-assignment/
├── src/
│   ├── index.php
│   └── db.php
├── database/
├── screenshots/
├── Dockerfile
├── compose.yaml
├── .dockerignore
├── .gitignore
└── README.md
```

## Running the Application

### Prerequisites

- Docker Engine
- Docker Compose

### Start the application

Clone the repository:

```bash
git clone https://github.com/Thobeats/docker-assignment.git
cd docker-assignment
```

Start the application:

```bash
docker compose up -d --build
```

Open the application:

http://localhost:8080

### Stop the application

```bash
docker compose down
```

## Docker Hub Image

The published image is available at:

https://hub.docker.com/r/thobeats/docker-assignment

Pull the image:

```bash
docker pull thobeats/docker-assignment:1.0
```

## Docker Volumes

A named Docker volume called `task_manager_data` is used to persist the SQLite database.

The volume is mounted at:

`/var/www/html/database`

This ensures that application data remains available even when the application container is removed and recreated.

## Docker Networking

The application uses a Docker bridge network named `task-network`.

This provides an isolated network for the application container and allows additional services to be connected in the future.

## Docker Compose Services

The Compose configuration defines one service:

- **app:** Runs the PHP application using Apache.

A separate database container is unnecessary because SQLite runs within the application environment.

## Screenshots

Screenshots demonstrating the Docker implementation are available in the `screenshots/` directory.

## Lessons Learned

Through this project, I learned:

- How to create a Dockerfile and build a Docker image.
- How to run and manage containers.
- How to persist application data using Docker volumes.
- How Docker bridge networking works.
- How to orchestrate containers using Docker Compose.
- How to publish Docker images to Docker Hub.
- How to version-control and document a containerized application using GitHub.