# latest version
FROM php:8-apache

RUN date

# Set locales
RUN apt-get update &&\
	apt-get install -y locales locales-all &&\
	locale-gen de_DE.UTF-8	
ENV LC_ALL de_DE.UTF-8 
ENV LANG de_DE.UTF-8 
ENV LANGUAGE de_DE.UTF-8
ENV CONFIG_UNICODE_USING_LOCALE=y

# Install xdebug extension
# latest version
#RUN pecl install xdebug && docker-php-ext-enable xdebug
# 2024-02-28 Workaround using CFLAGS (remove if possible!!!!!!!!!!!!!!!!!!!!!!!!)
RUN CFLAGS="$CFLAGS -D_GNU_SOURCE" pecl install xdebug && docker-php-ext-enable xdebug

# Install DB layer mysqli
#RUN docker-php-ext-install mysqli
# 2024-02-28 Workaround using CFLAGS (remove if possible!!!!!!!!!!!!!!!!!!!!!!!!)
RUN CFLAGS="$CFLAGS -D_GNU_SOURCE" docker-php-ext-install mysqli

# install PHPunit etc.	
RUN apt-get update &&\
	apt-get install --no-install-recommends --assume-yes --quiet wget &&\
	cd /usr/local/bin &&\
	wget https://phar.phpunit.de/phpunit-9.phar &&\
	mv phpunit-9.phar /usr/local/bin/phpunit &&\
	chmod +x phpunit &&\
	./phpunit --version

# install PHP_CodeSniffer	
RUN cd /usr/local/bin &&\
	wget -O phpcs.phar https://squizlabs.github.io/PHP_CodeSniffer/phpcs.phar &&\
	mv phpcs.phar /usr/local/bin/phpcs &&\
	chmod +x phpcs

# install PHP_CodeBeautyfier	
RUN cd /usr/local/bin &&\
	wget https://squizlabs.github.io/PHP_CodeSniffer/phpcbf.phar &&\
	mv phpcbf.phar /usr/local/bin/phpcbf &&\
	chmod +x phpcbf

# install PHPDocumentor	
RUN cd /usr/local/bin &&\
	wget http://www.phpdoc.org/phpDocumentor.phar &&\
	mv phpDocumentor.phar /usr/local/bin/phpdoc &&\
	chmod +x phpdoc

# install Doxygen
RUN apt-get update &&\	
	apt-get install -y doxygen graphviz

# or Use default development configuration
RUN mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

# Copy xdebug configuration for remote debugging
COPY ./xdebug.ini /usr/local/etc/php/conf.d/xdebug.ini

#Activate Export of environment variables (for demo)
RUN echo 'variables_order = "EGPCS"' >> $PHP_INI_DIR/php.ini

#Create tmp dir for demos etc.
RUN mkdir /tmp/generated &&\
	chmod a=rwx /tmp/generated &&\
	chmod a=rwx /usr/local/bin &&\
	chmod a=rwx /usr/local/bin/phpunit

# Cleaning...
RUN \
	apt-get autoremove -y && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/*
# ********** "Done!" ****************
# Do not forget to tag the image before uploading to dockerhub