# Use lightweight PHP CLI image
FROM php:8.2-cli-alpine

# Set working directory inside container
WORKDIR /app

# Copy application files
COPY . /app

# Expose port
EXPOSE 8000

# Start PHP built-in web server binding to all network interfaces
CMD ["php", "-S", "0.0.0.0:8000"]