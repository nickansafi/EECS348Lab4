# This is a comment line
CC=gcc
# CFLAGS will be the options passed to the compiler.
CFLAGS=-c
OBJECTS = main.o isEven.o isOdd.o
all: prog
prog: $(OBJECTS)
	$(CC) $(OBJECTS) -o prog
%.o: %.c
	$(CC) $(CFLAGS) $<
clean:
	rm -rf *.o prog