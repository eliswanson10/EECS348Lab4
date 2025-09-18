execute: main.o isOdd.o
	g++ main.o isOdd.o -o execute

main.o: main.c
	g++ -c main.c

isOdd.o: isOdd.c
	g++ -c isOdd.c

clean:
	rm *.o execute

