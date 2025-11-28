FROM alpine:3.22

RUN apk update &&\
    apk upgrade &&\
    apk add --no-cache \
        alpine-sdk \
        linux-headers \
        git \
        zlib-dev \
        openssl-dev \
        gperf \
        php \
        cmake

WORKDIR /app
RUN git clone https://github.com/tdlib/td.git

WORKDIR /app/td
RUN mkdir build && cd build && \
    cmake -DCMAKE_BUILD_TYPE=Release .. && \
    cmake --build . -- -j$(nproc)
    
RUN cmake --build . --target install

CMD ["sh"]