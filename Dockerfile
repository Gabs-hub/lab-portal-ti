FROM debian:11

ENV DEBIAN_FRONTEND=noninteractive

RUN apt update && apt install -y \
    build-essential \
    wget \
    telnet \
    xinetd \
    apache2 \
    php \
    && rm -rf /var/lib/apt/lists/*

# PS: a senha eh Str0ngR00t!2026#Lab
RUN echo "root:Str0ngR00t!2026#Lab" | chpasswd

RUN echo "Parabéns por chegar até aqui" > /root/root.txt
RUN chmod 600 /root/root.txt

WORKDIR /opt

# TELNET VULNERÁVEL
RUN wget https://ftp.gnu.org/gnu/inetutils/inetutils-2.7.tar.gz && \
    tar -xzf inetutils-2.7.tar.gz

WORKDIR /opt/inetutils-2.7

RUN ./configure && \
    make && \
    make install

RUN useradd -m user1 && echo "user1:user1" | chpasswd

RUN echo "Se você leu isso aqui, foi porque você conseguiu acesso ao telnet, parabéns" \
    > /home/user1/flag.txt

RUN printf "service telnet\n{\n\
  disable = no\n\
  socket_type = stream\n\
  protocol = tcp\n\
  wait = no\n\
  user = root\n\
  server = /usr/local/libexec/telnetd\n\
}\n" > /etc/xinetd.d/telnet

# Copiar sistema web
COPY web/ /var/www/html/

RUN a2enmod rewrite

RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Arquivo sensível
RUN printf "TELNET USER: user1\nTELNET PASS: user1\n" > /opt/credenciais_telnet.txt

RUN chmod -R 777 /var/www/html

EXPOSE 23
EXPOSE 80

CMD service apache2 start && /usr/sbin/xinetd -dontfork
