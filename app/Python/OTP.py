import random as rn
import math as m

otp = str(rn.randint(1,9))
for i in range(1,6):
    otp = otp + str(m.floor(rn.random()*9))

print(otp)