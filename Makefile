all: target/debug/net.nosial.fslib.ncc target/release/net.nosial.fslib.ncc
target/debug/net.nosial.fslib.ncc:
	ncc build --configuration debug --log-level debug
target/release/net.nosial.fslib.ncc:
	ncc build --configuration release --log-level debug

test:
	phpunit --configuration phpunit.xml


docs:
	phpdoc --config phpdoc.dist.xml

clean:
	rm target/debug/net.nosial.fslib.ncc
	rm target/release/net.nosial.fslib.ncc
	rm target/docs
	rm target/cache

.PHONY: all install clean test docs