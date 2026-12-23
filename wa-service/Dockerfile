FROM node:22

WORKDIR /app

COPY package.json ./
RUN npm install --omit=dev --no-audit --no-fund

COPY server.js ./
RUN mkdir -p /app/auth_info

EXPOSE 3000

CMD ["node", "server.js"]
